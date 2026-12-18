<?php

use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CitizenPortalController;
use App\Http\Controllers\DompetAjaibController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\FamilyCareController;
use App\Http\Controllers\LoketPulseController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\SakaAssistantController;
use App\Http\Controllers\SakpintuController;
use App\Http\Controllers\SuperAdminGovernanceController;
use Illuminate\Support\Facades\Route;

// Public Citizen Tools
Route::get('/', [SakpintuController::class, 'home'])->name('home');
Route::get('/dompet-ajaib', [DompetAjaibController::class, 'index'])->name('dompet.ajaib');
Route::get('/api/dompet-ajaib/plan', [DompetAjaibController::class, 'plan'])->name('dompet.ajaib.plan');
Route::get('/diagnosa', [SakpintuController::class, 'diagnose'])->name('diagnose');
Route::get('/inspektor-berkas', [SakpintuController::class, 'inspector'])->name('inspector');
Route::get('/studio-surat', [SakpintuController::class, 'studio'])->name('studio');
Route::get('/radar-transparansi', [SakpintuController::class, 'radar'])->name('radar');
Route::redirect('/radar-pungli', '/radar-transparansi', 301);

// Pusat Edukasi Warga (Interactive Civic Learning Center)
Route::get('/edukasi', [EducationController::class, 'index'])->name('edukasi.index');
Route::get('/edukasi/{slug}', [EducationController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('edukasi.show');
Route::redirect('/edukasii', '/edukasi', 301);

Route::post('/radar-transparansi/laporan', [SakpintuController::class, 'storeReport'])
    ->middleware('throttle:15,1')
    ->name('radar.report');
Route::post('/radar-transparansi/usulan-aturan', [SakpintuController::class, 'storeSuggestion'])
    ->middleware('throttle:15,1')
    ->name('radar.suggestion');

// Fase 2: Peta Instansi + GPS + OSRM Routing + Radar Pungli 4 Warna
Route::get('/peta', [MapController::class, 'index'])->name('maps');
Route::get('/api/peta/search', [MapController::class, 'search'])
    ->middleware('throttle:60,1')
    ->name('maps.search');
Route::get('/api/peta/place-photo', [MapController::class, 'placePhoto'])
    ->middleware('throttle:30,1')
    ->name('maps.place_photo');
Route::get('/api/peta/office/{office}/live-place', [MapController::class, 'officeLivePlace'])
    ->middleware('throttle:30,1')
    ->name('maps.office_live_place');

// Denyut Loket Live: crowd-sourced counter telemetry (blanko habis / server eror / antre / calo)
Route::get('/api/loket-pulse', [LoketPulseController::class, 'index'])
    ->middleware('throttle:60,1')
    ->name('loket.pulse.index');
Route::post('/api/loket-pulse', [LoketPulseController::class, 'store'])
    ->middleware('throttle:12,1')
    ->name('loket.pulse.store');

// Titip Urus & Saka Bahasa Ibu: no-login elderly-friendly family packet
Route::post('/api/paket-keluarga', [FamilyCareController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('family.store');
Route::get('/paket-keluarga/{token}', [FamilyCareController::class, 'show'])
    ->where('token', '[a-z0-9\-]{8,40}')
    ->name('family.show');
Route::post('/api/paket-keluarga/{token}/ping', [FamilyCareController::class, 'ping'])
    ->where('token', '[a-z0-9\-]{8,40}')
    ->middleware('throttle:20,1')
    ->name('family.ping');

// Auth & Role Switcher
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
});
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/auth/google/demo', [AuthController::class, 'googleDemoLogin'])->middleware('throttle:10,1')->name('auth.google.demo');
Route::post('/masuk-demo', [AuthController::class, 'demoLogin'])->middleware('throttle:20,1')->name('login.demo');
Route::post('/demo/reset', [AuthController::class, 'resetDemo'])->middleware('throttle:5,10')->name('demo.reset');
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public Anonymous Pungli Report Submission (no login required, throttled)
Route::post('/lapor', [CitizenPortalController::class, 'storePublicTicket'])
    ->middleware('throttle:10,1')
    ->name('lapor.store');

// Fase 3: Portal Warga (Wajib login)
Route::prefix('portal-warga')->name('portal.warga')->middleware('auth')->group(function () {
    Route::get('/', [CitizenPortalController::class, 'index']);
    Route::get('/tiket', [CitizenPortalController::class, 'tickets'])->name('.tickets');
    Route::get('/lapor', [CitizenPortalController::class, 'create'])->name('.create');
    Route::post('/tiket', [CitizenPortalController::class, 'storeTicket'])->middleware('throttle:10,1')->name('.ticket');
    Route::get('/dompet-ajaib', [DompetAjaibController::class, 'index'])->name('.dompet');
    Route::get('/peta', [MapController::class, 'index'])->name('.maps');
    Route::get('/diagnosa', [SakpintuController::class, 'diagnose'])->name('.diagnose');
    Route::get('/berkas', [SakpintuController::class, 'inspector'])->name('.inspector');
    Route::get('/surat', [SakpintuController::class, 'studio'])->name('.studio');
    Route::get('/radar', [SakpintuController::class, 'radar'])->name('.radar');
    Route::get('/edukasi', [EducationController::class, 'wargaIndex'])->name('.edukasi');
    Route::get('/edukasi/{slug}', [EducationController::class, 'wargaShow'])
        ->where('slug', '[a-z0-9\-]+')
        ->name('.edukasi.show');
});

// Private Ticket Evidence Stream (auth + PungliTicketPolicy: owner / CS / Super Admin / assigned agency only)
Route::get('/tiket/{ticket}/bukti', [CitizenPortalController::class, 'showEvidence'])
    ->middleware('auth')
    ->name('ticket.evidence');

// Fase 3: Live Chat Citizen API (Gemini Hybrid AI -> CS Handover via AJAX Polling)
Route::prefix('api/chat')->middleware('throttle:45,1')->group(function () {
    Route::post('/init', [ChatController::class, 'initSession'])->name('chat.init');
    Route::get('/messages', [ChatController::class, 'pollMessages'])->name('chat.poll');
    Route::post('/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/request-agent', [ChatController::class, 'requestAgent'])->name('chat.request_agent');
    Route::post('/reset', [ChatController::class, 'resetSession'])->name('chat.reset');
});

// Live Voice AI Co-Pilot "Saka" & Agentic Guided Navigation API (Gemini Tool Calling + Neural TTS)
Route::prefix('api/ai-assistant')->middleware('throttle:45,1')->group(function () {
    Route::post('/chat', [SakaAssistantController::class, 'chat'])->name('saka.chat');
    Route::post('/tts', [SakaAssistantController::class, 'tts'])->name('saka.tts');
});

// Fase 3: Portal Admin Multi-Role (Super Admin, CS, Instansi Kepolisian/Pemda/Imigrasi/Ombudsman)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super_admin,cs,agency'])->group(function () {
    Route::get('/', [AdminPortalController::class, 'index'])->name('portal');
    Route::get('/tiket', [AdminPortalController::class, 'tickets'])->name('tickets');
    Route::get('/chat', [AdminPortalController::class, 'chat'])->middleware('role:super_admin,cs')->name('chat');
    Route::get('/radar', [AdminPortalController::class, 'radar'])->middleware('role:super_admin')->name('radar');
    Route::get('/moderasi', [SuperAdminGovernanceController::class, 'moderation'])->middleware('role:super_admin')->name('moderation');
    Route::get('/konten', [SuperAdminGovernanceController::class, 'content'])->middleware('role:super_admin')->name('content');
    Route::get('/users', [AdminPortalController::class, 'users'])->middleware('role:super_admin')->name('users');
    Route::get('/audit', [SuperAdminGovernanceController::class, 'auditLogs'])->middleware('role:super_admin')->name('audit');
    Route::get('/pengaturan', [SuperAdminGovernanceController::class, 'settings'])->middleware('role:super_admin')->name('settings');
    Route::get('/laporan-eksekutif', [SuperAdminGovernanceController::class, 'executiveReport'])->middleware('role:super_admin')->name('executive_report');
    Route::get('/ekspor/{type}', [SuperAdminGovernanceController::class, 'exportCsv'])->middleware('role:super_admin')->name('export');

    Route::post('/tiket/{ticket}/verifikasi', [AdminPortalController::class, 'verifyAndAssignTicket'])->name('ticket.verify');
    Route::post('/tiket/{ticket}/tindaklanjut', [AdminPortalController::class, 'respondTicket'])->name('ticket.respond');
    Route::post('/instansi', [SuperAdminGovernanceController::class, 'storeOffice'])->middleware('role:super_admin')->name('office.store');
    Route::post('/instansi/{office}/profil', [SuperAdminGovernanceController::class, 'updateOfficeProfile'])->middleware('role:super_admin')->name('office.profile');
    Route::delete('/instansi/{office}', [SuperAdminGovernanceController::class, 'destroyOffice'])->middleware('role:super_admin')->name('office.destroy');
    Route::post('/instansi/{office}/radar', [AdminPortalController::class, 'updateOfficeRadar'])->middleware('role:super_admin')->name('office.radar');
    Route::post('/moderasi/laporan/{report}', [SuperAdminGovernanceController::class, 'moderateReport'])->middleware('role:super_admin')->name('moderation.report');
    Route::post('/moderasi/usulan/{suggestion}', [SuperAdminGovernanceController::class, 'moderateSuggestion'])->middleware('role:super_admin')->name('moderation.suggestion');
    Route::post('/moderasi/pulse/{pulse}/selesai', [SuperAdminGovernanceController::class, 'expirePulse'])->middleware('role:super_admin')->name('moderation.pulse.expire');
    Route::delete('/moderasi/pulse/{pulse}', [SuperAdminGovernanceController::class, 'destroyPulse'])->middleware('role:super_admin')->name('moderation.pulse.destroy');
    Route::post('/konten/layanan', [SuperAdminGovernanceController::class, 'storeService'])->middleware('role:super_admin')->name('content.service.store');
    Route::post('/konten/layanan/{service}', [SuperAdminGovernanceController::class, 'updateService'])->middleware('role:super_admin')->name('content.service.update');
    Route::delete('/konten/layanan/{service}', [SuperAdminGovernanceController::class, 'destroyService'])->middleware('role:super_admin')->name('content.service.destroy');
    Route::post('/konten/kompresi', [SuperAdminGovernanceController::class, 'updateCompressionLimits'])->middleware('role:super_admin')->name('content.compression.update');
    Route::post('/pengaturan', [SuperAdminGovernanceController::class, 'updateSettings'])->middleware('role:super_admin')->name('settings.update');
    Route::post('/users', [SuperAdminGovernanceController::class, 'storeStaffUser'])->middleware('role:super_admin')->name('user.store');
    Route::post('/users/{targetUser}/role', [AdminPortalController::class, 'updateUserRole'])->middleware('role:super_admin')->name('user.role');
    Route::post('/users/{targetUser}/reset-password', [SuperAdminGovernanceController::class, 'resetUserPassword'])->middleware('role:super_admin')->name('user.reset_password');
    Route::delete('/users/{targetUser}', [SuperAdminGovernanceController::class, 'destroyUser'])->middleware('role:super_admin')->name('user.destroy');

    // CS Live Chat Console AJAX API (strictly super_admin & cs)
    Route::middleware('role:super_admin,cs')->group(function () {
        Route::get('/api/chat/sessions', [AdminPortalController::class, 'listChatSessions'])->name('chat.sessions');
        Route::get('/api/chat/sessions/{session}', [AdminPortalController::class, 'showChatSession'])->name('chat.show');
        Route::post('/api/chat/sessions/{session}/claim', [AdminPortalController::class, 'claimChatSession'])->name('chat.claim');
        Route::post('/api/chat/sessions/{session}/reply', [AdminPortalController::class, 'replyChatSession'])->name('chat.reply');
        Route::post('/api/chat/sessions/{session}/close', [AdminPortalController::class, 'closeChatSession'])->name('chat.close');
    });
});
