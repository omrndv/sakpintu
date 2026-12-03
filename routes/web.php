<?php

use App\Http\Controllers\SakpintuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SakpintuController::class, 'home'])->name('home');
Route::get('/diagnosa', [SakpintuController::class, 'diagnose'])->name('diagnose');
Route::get('/inspektor-berkas', [SakpintuController::class, 'inspector'])->name('inspector');
Route::get('/studio-surat', [SakpintuController::class, 'studio'])->name('studio');
Route::get('/radar-transparansi', [SakpintuController::class, 'radar'])->name('radar');

Route::post('/radar-transparansi/laporan', [SakpintuController::class, 'storeReport'])->name('radar.report');
Route::post('/radar-transparansi/usulan-aturan', [SakpintuController::class, 'storeSuggestion'])->name('radar.suggestion');
