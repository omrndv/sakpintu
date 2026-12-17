<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\PublicOffice;
use App\Models\PungliTicket;
use App\Models\User;
use App\Services\LoketTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPortalController extends Controller
{
    private function ticketQueryForUser(User $user)
    {
        $query = PungliTicket::with(['service', 'office', 'csHandler', 'agencyHandler'])->latest();
        if ($user->isAgency()) {
            $query->where('target_agency_type', $user->agency_type);
        }

        return $query;
    }

    private function prioritizedTickets($tickets)
    {
        return $tickets->sortBy(function ($tk) {
            $rank = match ($tk->status) {
                'submitted' => 0,
                'verified_cs' => 1,
                'assigned_agency', 'in_progress' => 2,
                'resolved' => 3,
                default => 4,
            };

            return [$rank, -($tk->created_at?->timestamp ?? 0)];
        })->values();
    }

    private function sharedAdminContext(User $user): array
    {
        return [
            'user' => $user,
            'waitingChatCount' => ChatSession::where('status', 'waiting_cs')->count(),
            'ticketsCount' => $this->ticketQueryForUser($user)->count(),
            'officesCount' => $user->isSuperAdmin() ? PublicOffice::count() : 0,
            'usersCount' => $user->isSuperAdmin() ? User::count() : 0,
        ];
    }

    public function index(): View|RedirectResponse
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login', ['redirect' => route('admin.portal')]);
        }
        if (! $user->isStaff()) {
            return redirect()->route('portal.warga');
        }

        $tickets = $this->ticketQueryForUser($user)->get();

        return view('pages.admin.overview', array_merge($this->sharedAdminContext($user), [
            'pageHeading' => 'Ringkasan',
            'tickets' => $tickets,
            'prioritizedTickets' => $this->prioritizedTickets($tickets),
            'loketAlerts' => app(LoketTelemetryService::class)->cityAlerts(),
            'stats' => [
                'total_tickets' => $tickets->count(),
                'pending_cs' => $tickets->where('status', 'submitted')->count(),
                'in_agency' => $tickets->whereIn('status', ['assigned_agency', 'in_progress'])->count(),
                'resolved' => $tickets->where('status', 'resolved')->count(),
            ],
        ]));
    }

    public function tickets(): View
    {
        $user = auth()->user();
        $tickets = $this->ticketQueryForUser($user)->get();

        return view('pages.admin.tickets', array_merge($this->sharedAdminContext($user), [
            'pageHeading' => 'Tiket Laporan',
            'prioritizedTickets' => $this->prioritizedTickets($tickets),
            'stats' => [
                'total_tickets' => $tickets->count(),
                'pending_cs' => $tickets->where('status', 'submitted')->count(),
                'in_agency' => $tickets->whereIn('status', ['assigned_agency', 'in_progress'])->count(),
                'resolved' => $tickets->where('status', 'resolved')->count(),
            ],
        ]));
    }

    public function chat(): View
    {
        $user = auth()->user();
        abort_unless($user && ($user->isCs() || $user->isSuperAdmin()), 403);

        return view('pages.admin.chat', array_merge($this->sharedAdminContext($user), [
            'pageHeading' => 'Live Chat CS',
        ]));
    }

    public function radar(): View
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        return view('pages.admin.radar', array_merge($this->sharedAdminContext($user), [
            'pageHeading' => 'Skor Radar Peta',
            'offices' => PublicOffice::orderBy('city')->orderBy('name')->get(),
        ]));
    }

    public function users(): View
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        return view('pages.admin.users', array_merge($this->sharedAdminContext($user), [
            'pageHeading' => 'Role & Akun',
            'users' => User::orderBy('role')->orderBy('name')->get(),
        ]));
    }

    /**
     * CS / Super Admin verifies a ticket and assigns it to the relevant agency.
     * ONLY after verification here does a pungli report impact the linked office's Radar Pungli score.
     */
    public function verifyAndAssignTicket(Request $request, PungliTicket $ticket): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && ($user->isCs() || $user->isSuperAdmin()), 403);

        $validated = $request->validate([
            'action' => ['required', 'in:assign,reject'],
            'target_agency_type' => ['nullable', 'in:polisi,pemda,imigrasi,ombudsman'],
            'cs_note' => ['required', 'string', 'min:5', 'max:800'],
        ]);

        if ($validated['action'] === 'reject') {
            $ticket->update([
                'status' => 'rejected',
                'handled_by_cs_id' => $user->id,
                'cs_note' => $validated['cs_note'],
            ]);

            return back()->with('admin_success', "Tiket {$ticket->ticket_code} ditandai sebagai ditolak / data kurang.");
        }

        $wasUnverified = $ticket->status === 'submitted';

        $ticket->update([
            'status' => 'assigned_agency',
            'target_agency_type' => $validated['target_agency_type'] ?: 'ombudsman',
            'handled_by_cs_id' => $user->id,
            'cs_note' => $validated['cs_note'],
        ]);

        // Update linked PublicOffice Radar score ONLY upon first CS verification
        if ($wasUnverified && $ticket->public_office_id && $ticket->pungli_delta > 0) {
            $office = PublicOffice::find($ticket->public_office_id);
            if ($office) {
                $totalReports = $office->reports_count + 1;
                $estimatedClean = (int) round(($office->clean_rate / 100) * $office->reports_count);
                $newCleanRate = max(5, (int) round(($estimatedClean / $totalReports) * 100));
                $office->update([
                    'reports_count' => $totalReports,
                    'clean_rate' => $newCleanRate,
                ]);
            }
        }

        return back()->with('admin_success', "Tiket {$ticket->ticket_code} terverifikasi dan diteruskan ke {$ticket->fresh()->agency_label}.");
    }

    public function respondTicket(Request $request, PungliTicket $ticket): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && ($user->isAgency() || $user->isSuperAdmin()), 403);

        if ($user->isAgency() && $ticket->target_agency_type !== $user->agency_type) {
            abort(403, 'Tiket ini bukan wewenang instansi Anda.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:in_progress,resolved'],
            'agency_response' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $ticket->update([
            'status' => $validated['status'],
            'handled_by_agency_id' => $user->id,
            'agency_response' => $validated['agency_response'],
        ]);

        return back()->with('admin_success', "Tindak lanjut tiket {$ticket->ticket_code} berhasil disimpan dan tampil di Portal Warga.");
    }

    public function updateOfficeRadar(Request $request, PublicOffice $office): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'clean_rate' => ['required', 'integer', 'min:0', 'max:100'],
            'pungli_note' => ['nullable', 'string', 'max:400'],
        ]);

        $office->update($validated);

        return back()->with('admin_success', "Skor Radar Pungli {$office->name} diperbarui ke {$office->clean_rate}% ({$office->radar_label}).");
    }

    /**
     * Super Admin updates a user's role and agency assignment.
     */
    public function updateUserRole(Request $request, User $targetUser): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        if ($targetUser->is($user)) {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah role akun Anda sendiri.']);
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(UserRole::values())],
            'agency_type' => ['nullable', 'in:polisi,pemda,imigrasi,ombudsman'],
        ]);

        $agencyLabels = [
            'polisi' => 'Kepolisian / Propam',
            'pemda' => 'Pemda / Disdukcapil',
            'imigrasi' => 'Ditjen Imigrasi',
            'ombudsman' => 'Ombudsman RI',
        ];

        $agencyType = $validated['role'] === UserRole::Agency->value ? ($validated['agency_type'] ?: 'ombudsman') : null;
        $agencyName = match ($validated['role']) {
            UserRole::Agency->value => $agencyLabels[$agencyType] ?? 'Instansi Pengawas',
            UserRole::Cs->value => 'Tim CS & Verifikasi SAKPINTU',
            UserRole::SuperAdmin->value => 'Administrator Sistem',
            default => null,
        };

        $targetUser->forceFill([
            'role' => $validated['role'],
            'agency_type' => $agencyType,
            'agency_name' => $agencyName,
        ])->save();

        return back()->with('admin_success', "Role untuk {$targetUser->name} diperbarui menjadi {$targetUser->fresh()->role_label}.");
    }

    // ==================== CS LIVE CHAT CONSOLE API ====================

    public function listChatSessions(): JsonResponse
    {
        $user = auth()->user();
        abort_unless($user && ($user->isCs() || $user->isSuperAdmin()), 403);

        $sessions = ChatSession::with(['assignedCs', 'messages' => fn ($q) => $q->latest('id')->limit(10)])
            ->orderByRaw("CASE status WHEN 'waiting_cs' THEN 1 WHEN 'assigned_cs' THEN 2 WHEN 'bot' THEN 3 ELSE 4 END")
            ->orderByDesc('last_message_at')
            ->limit(30)
            ->get();

        return response()->json([
            'sessions' => $sessions->map(function (ChatSession $s) {
                $citizenMsg = $s->messages->firstWhere('sender_type', 'user');
                $fallbackMsg = $s->messages->first();

                return [
                    'id' => $s->id,
                    'visitor_name' => $s->visitor_name,
                    'status' => $s->status,
                    'status_label' => $s->status_label,
                    'assigned_cs_name' => $s->assignedCs?->name,
                    'last_message' => $citizenMsg?->body ?? $fallbackMsg?->body ?? '',
                    'last_time' => $s->last_message_at?->diffForHumans() ?? '-',
                ];
            })->values(),
        ]);
    }

    public function showChatSession(ChatSession $session): JsonResponse
    {
        $user = auth()->user();
        abort_unless($user && ($user->isCs() || $user->isSuperAdmin()), 403);

        $session->load(['messages', 'assignedCs']);

        return response()->json([
            'session' => [
                'id' => $session->id,
                'visitor_name' => $session->visitor_name,
                'status' => $session->status,
                'status_label' => $session->status_label,
                'assigned_cs_name' => $session->assignedCs?->name,
            ],
            'messages' => $session->messages->map(fn (ChatMessage $m) => [
                'id' => $m->id,
                'sender_type' => $m->sender_type,
                'sender_name' => $m->sender_name,
                'body' => $m->body,
                'time' => $m->created_at?->format('H:i'),
            ])->values(),
        ]);
    }

    public function claimChatSession(ChatSession $session): JsonResponse
    {
        $user = auth()->user();
        abort_unless($user && ($user->isCs() || $user->isSuperAdmin()), 403);

        $session->update([
            'status' => 'assigned_cs',
            'assigned_cs_id' => $user->id,
            'last_message_at' => now(),
        ]);

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem',
            'body' => "Agen CS {$user->name} telah bergabung. Anda kini berbicara langsung dengan petugas manusia.",
        ]);

        return $this->showChatSession($session->fresh());
    }

    public function replyChatSession(Request $request, ChatSession $session): JsonResponse
    {
        $user = auth()->user();
        abort_unless($user && ($user->isCs() || $user->isSuperAdmin()), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        if ($session->status !== 'assigned_cs') {
            $session->update([
                'status' => 'assigned_cs',
                'assigned_cs_id' => $user->id,
            ]);
        }

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'cs',
            'sender_name' => $user->name,
            'body' => $validated['body'],
        ]);

        $session->update(['last_message_at' => now()]);

        return $this->showChatSession($session->fresh());
    }

    public function closeChatSession(ChatSession $session): JsonResponse
    {
        $user = auth()->user();
        abort_unless($user && ($user->isCs() || $user->isSuperAdmin()), 403);

        $session->update([
            'status' => 'closed',
            'last_message_at' => now(),
        ]);

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem',
            'body' => 'Sesi live chat bersama Agen CS telah selesai. Anda dapat memulai chat baru kapan saja.',
        ]);

        return $this->showChatSession($session->fresh());
    }
}
