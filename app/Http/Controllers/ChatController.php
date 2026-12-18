<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Services\LocalChatBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function __construct(
        private readonly LocalChatBotService $bot
    ) {}

    /**
     * Initialize or resume the citizen's live chat session.
     */
    public function initSession(Request $request): JsonResponse
    {
        if (\App\Models\SystemSetting::getValue('enable_live_chat_widget', '1') !== '1') {
            return response()->json(['message' => 'Live Chat sedang dinonaktifkan sementara.'], 503);
        }

        $session = $this->resolveSession($request, true);

        return response()->json($this->formatSession($session));
    }

    /**
     * AJAX polling endpoint for citizen chat widget (every ~2.5s when open).
     */
    public function pollMessages(Request $request): JsonResponse
    {
        $session = $this->resolveSession($request, false);
        if (! $session) {
            return response()->json(['session' => null, 'messages' => []]);
        }

        return response()->json($this->formatSession($session));
    }

    /**
     * Send a message from the citizen.
     * If session is in 'bot' mode -> local AI replies immediately.
     * If session is 'waiting_cs' or 'assigned_cs' -> AI stays silent so human CS replies!
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'token' => ['nullable', 'string', 'max:64'],
        ]);

        $session = $this->resolveSession($request, true);

        // If previously closed, reopen in bot mode
        if ($session->status === 'closed') {
            $session->update(['status' => 'bot', 'assigned_cs_id' => null]);
        }

        $senderName = auth()->check() ? auth()->user()->name : $session->visitor_name;

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'user',
            'sender_name' => $senderName,
            'body' => $validated['body'],
        ]);

        if ($session->status === 'bot') {
            if (\App\Models\SystemSetting::getValue('enable_saka_ai_auto_reply', '1') !== '1') {
                $session->update(['status' => 'waiting_cs']);
                ChatMessage::create([
                    'chat_session_id' => $session->id,
                    'sender_type' => 'system',
                    'sender_name' => 'Sistem',
                    'body' => 'Pesan Anda langsung diteruskan ke antrean Agen CS SAKPINTU.',
                ]);
            } else {
                $history = $session->messages()
                    ->latest('id')
                    ->limit(6)
                    ->get(['sender_type', 'body'])
                    ->reverse()
                    ->values()
                    ->map(fn (ChatMessage $m) => ['sender_type' => $m->sender_type, 'body' => $m->body])
                    ->all();

                $reply = $this->bot->reply($validated['body'], $history);
                ChatMessage::create([
                    'chat_session_id' => $session->id,
                    'sender_type' => 'bot',
                    'sender_name' => 'Asisten AI SAKPINTU',
                    'body' => $reply,
                ]);
            }
        }

        $session->update(['last_message_at' => now()]);

        return response()->json($this->formatSession($session->fresh()));
    }

    /**
     * Escalate from AI Bot -> Human CS queue (ala Shopee "Chat dengan Agen").
     */
    public function requestAgent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['nullable', 'string', 'max:64'],
            'context_summary' => ['nullable', 'string', 'max:1200'],
        ]);

        $session = $this->resolveSession($request, true);

        if ($session->status === 'bot' || $session->status === 'closed') {
            $session->update([
                'status' => 'waiting_cs',
                'assigned_cs_id' => null,
                'last_message_at' => now(),
            ]);

            $contextSummary = trim((string) ($validated['context_summary'] ?? ''));
            if ($contextSummary !== '') {
                ChatMessage::create([
                    'chat_session_id' => $session->id,
                    'sender_type' => 'system',
                    'sender_name' => 'Konteks Saka AI',
                    'body' => "Ringkasan percakapan AI sebelumnya:\n{$contextSummary}",
                ]);
            }

            ChatMessage::create([
                'chat_session_id' => $session->id,
                'sender_type' => 'system',
                'sender_name' => 'Sistem',
                'body' => 'Permintaan diteruskan ke antrean Agen CS. Asisten AI dijeda - riwayat percakapan Anda tetap terlihat agar Agen CS memahami konteks masalah Anda.',
            ]);
        }

        return response()->json($this->formatSession($session->fresh()));
    }

    /**
     * Reset / start a new conversation back in AI mode.
     */
    public function resetSession(Request $request): JsonResponse
    {
        $session = $this->resolveSession($request, false);
        if ($session) {
            $session->update(['status' => 'closed']);
        }

        $newSession = $this->createFreshSession();

        return response()->json($this->formatSession($newSession));
    }

    private function resolveSession(Request $request, bool $createIfMissing): ?ChatSession
    {
        $token = $request->header('X-Chat-Token') ?: $request->input('token') ?: $request->session()->get('sakpintu_chat_token');

        $session = null;
        if ($token) {
            $session = ChatSession::where('session_token', $token)->first();
            if ($session && $session->user_id !== null && $session->user_id !== auth()->id()) {
                abort(403, 'Anda tidak berwenang mengakses sesi chat ini.');
            }
        }

        if (! $session && auth()->check()) {
            $session = ChatSession::where('user_id', auth()->id())
                ->where('status', '!=', 'closed')
                ->latest('id')
                ->first();
        }

        if ($session && auth()->check() && $session->user_id === null) {
            $session->update([
                'user_id' => auth()->id(),
                'visitor_name' => auth()->user()->name,
            ]);
        }

        if (! $session && $createIfMissing) {
            $session = $this->createFreshSession();
        }

        if ($session) {
            $request->session()->put('sakpintu_chat_token', $session->session_token);
        }

        return $session;
    }

    private function createFreshSession(): ChatSession
    {
        $session = ChatSession::create([
            'session_token' => Str::random(32),
            'user_id' => auth()->id(),
            'visitor_name' => auth()->check() ? auth()->user()->name : 'Warga Tamu',
            'status' => 'bot',
            'last_message_at' => now(),
        ]);

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'bot',
            'sender_name' => 'Asisten AI SAKPINTU',
            'body' => 'Halo! Saya Asisten AI SAKPINTU. Tanyakan syarat dokumen, tarif resmi, atau lokasi instansi. Jika butuh bantuan manusia asli, klik "Chat dengan Agen (CS)" di atas.',
        ]);

        return $session;
    }

    private function formatSession(ChatSession $session): array
    {
        $session->loadMissing(['messages', 'assignedCs']);

        return [
            'session' => [
                'id' => $session->id,
                'token' => $session->session_token,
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
        ];
    }
}
