<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AssessmentProxyController;
use App\Http\Controllers\ClarificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\Gad7Controller;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Beranda Pasien (Desktop & Mobile responsif) + Mobile View
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/mobile', [DashboardController::class, 'mobile'])->name('dashboard.mobile');

// Petunjuk, Persetujuan & Pembuatan Draf Formulir
Route::get('/forms/FRM-GAD7', [Gad7Controller::class, 'show'])->name('gad7.show');
Route::post('/forms/FRM-GAD7', [Gad7Controller::class, 'submit'])->name('gad7.submit');

Route::get('/forms/{formId}/instructions', [AssessmentController::class, 'instructions'])
    ->name('forms.instructions');
Route::post('/forms/{formId}/start', [AssessmentController::class, 'start'])
    ->name('forms.start');

// Alur Pengisian, Peninjauan, Pengiriman, Hasil, Status, Klarifikasi & Tindak Lanjut
Route::prefix('/assessments/{id}')->name('assessments.')->group(function () {
    Route::get('/edit', [AssessmentController::class, 'edit'])->name('edit');
    Route::get('/review', [AssessmentController::class, 'review'])->name('review');
    Route::post('/submit', [AssessmentController::class, 'submit'])->name('submit');
    Route::get('/success', [AssessmentController::class, 'success'])->name('success');
    Route::get('/results', [ResultController::class, 'show'])->name('results');
    Route::get('/status', [TrackingController::class, 'status'])->name('status');
    Route::get('/clarification', [ClarificationController::class, 'show'])->name('clarification');
    Route::post('/clarifications/{cid}/reply', [ClarificationController::class, 'reply'])->name('clarification.reply');
    Route::get('/follow-up', [FollowUpController::class, 'show'])->name('follow-up');
    Route::delete('/', [HistoryController::class, 'destroyDraft'])->name('destroy');
});

// Riwayat Assessment & Ikhtisar Tindak Lanjut
Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
Route::get('/follow-up', [FollowUpController::class, 'index'])->name('follow-up.index');

// Pengaturan Akun Pasien, Identitas Mahasiswa & Diagnostik API
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings/context', [SettingsController::class, 'updateContext'])->name('settings.context');
Route::post('/settings/reset-student', [SettingsController::class, 'resetStudent'])->name('settings.reset-student');

// Backend-for-Frontend (BFF) JSON Proxy ke REST API Dosen (CSRF protected, Bearer Token server-side)
Route::prefix('/api-proxy')->name('proxy.')->group(function () {
    Route::get('/health', [AssessmentProxyController::class, 'health'])->name('health');
    Route::patch('/assessments/{id}', [AssessmentProxyController::class, 'saveDraft'])->name('assessments.patch');
    Route::put('/assessments/{id}', [AssessmentProxyController::class, 'replaceDraft'])->name('assessments.put');
    Route::post('/forms/{formId}/validate', [AssessmentProxyController::class, 'validateForm'])->name('forms.validate');
});
