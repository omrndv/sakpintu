<?php

use App\Http\Controllers\AdminPortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CitizenPortalController;
use App\Http\Controllers\DompetAjaibController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\SakpintuController;
use Illuminate\Support\Facades\Route;

// Public Citizen Tools
Route::get('/', [SakpintuController::class, 'home'])->name('home');
Route::get('/dompet-ajaib', [DompetAjaibController::class, 'index'])->name('dompet.ajaib');
Route::get('/api/dompet-ajaib/plan', [DompetAjaibController::class, 'plan'])->name('dompet.ajaib.plan');
Route::get('/diagnosa', [SakpintuController::class, 'diagnose'])->name('diagnose');
Route::get('/inspektor-berkas', [SakpintuController::class, 'inspector'])->name('inspector');
Route::get('/studio-surat', [SakpintuController::class, 'studio'])->name('studio');
Route::get('/radar-transparansi', [SakpintuController::class, 'radar'])->name('radar');

Route::post('/radar-transparansi/laporan', [SakpintuController::class, 'storeReport'])->name('radar.report');
Route::post('/radar-transparansi/usulan-aturan', [SakpintuController::class, 'storeSuggestion'])->name('radar.suggestion');

// Fase 2: Peta Instansi + GPS + OSRM Routing + Radar Pungli 4 Warna
Route::get('/peta', [MapController::class, 'index'])->name('maps');
Route::get('/api/peta/search', [MapController::class, 'search'])->name('maps.search');

// Auth & Role Switcher
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.submit');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.submit');
Route::post('/masuk-demo', [AuthController::class, 'demoLogin'])->name('login.demo');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

// Fase 3: Portal Warga (All citizen tools also accessible inside Warga Dashboard shell!)
Route::prefix('portal-warga')->name('portal.warga')->group(function () {
    Route::get('/', [CitizenPortalController::class, 'index']);
    Route::post('/tiket', [CitizenPortalController::class, 'storeTicket'])->name('.ticket');
    Route::get('/dompet-ajaib', [DompetAjaibController::class, 'index'])->name('.dompet');
    Route::get('/peta', [MapController::class, 'index'])->name('.maps');
    Route::get('/diagnosa', [SakpintuController::class, 'diagnose'])->name('.diagnose');
    Route::get('/berkas', [SakpintuController::class, 'inspector'])->name('.inspector');
    Route::get('/surat', [SakpintuController::class, 'studio'])->name('.studio');
    Route::get('/radar', [SakpintuController::class, 'radar'])->name('.radar');
});

// Fase 3: Live Chat Citizen API (Rule-Based AI -> CS Handover via AJAX Polling)
Route::post('/api/chat/init', [ChatController::class, 'initSession'])->name('chat.init');
Route::get('/api/chat/messages', [ChatController::class, 'pollMessages'])->name('chat.poll');
Route::post('/api/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
Route::post('/api/chat/request-agent', [ChatController::class, 'requestAgent'])->name('chat.request_agent');
Route::post('/api/chat/reset', [ChatController::class, 'resetSession'])->name('chat.reset');

// Fase 3: Portal Admin Multi-Role (Super Admin, CS, Instansi Kepolisian/Pemda/Imigrasi/Ombudsman)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminPortalController::class, 'index'])->name('portal');
    Route::post('/tiket/{ticket}/verifikasi', [AdminPortalController::class, 'verifyAndAssignTicket'])->name('ticket.verify');
    Route::post('/tiket/{ticket}/tindaklanjut', [AdminPortalController::class, 'respondTicket'])->name('ticket.respond');
    Route::post('/instansi/{office}/radar', [AdminPortalController::class, 'updateOfficeRadar'])->name('office.radar');
    Route::post('/users/{targetUser}/role', [AdminPortalController::class, 'updateUserRole'])->name('user.role');

    // CS Live Chat Console AJAX API
    Route::get('/api/chat/sessions', [AdminPortalController::class, 'listChatSessions'])->name('chat.sessions');
    Route::get('/api/chat/sessions/{session}', [AdminPortalController::class, 'showChatSession'])->name('chat.show');
    Route::post('/api/chat/sessions/{session}/claim', [AdminPortalController::class, 'claimChatSession'])->name('chat.claim');
    Route::post('/api/chat/sessions/{session}/reply', [AdminPortalController::class, 'replyChatSession'])->name('chat.reply');
    Route::post('/api/chat/sessions/{session}/close', [AdminPortalController::class, 'closeChatSession'])->name('chat.close');
});
