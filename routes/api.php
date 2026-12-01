<?php

use App\Http\Controllers\Api\AnalyticsAndConfigController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatbotController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\WidgetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SPADA UNG Helpdesk & AI Chatbot REST API Routes
|--------------------------------------------------------------------------
| Berdasarkan Dokumen Laporan Hasil Elisitasi Kebutuhan Perangkat Lunak:
| - Kebutuhan Fungsional Diterima: KF-01, KF-03, KF-04, KF-05, KF-06, KF-07
| - Kebutuhan Non-Fungsional Diterima: KN-01, KN-03, KN-04, KN-05, KN-06, KN-07
| - Matriks Hak Akses (RBAC): Tabel 2.23 (Mahasiswa, Dosen, Petugas L1, Admin L2, Pimpinan)
*/

// 1. Endpoint Publik / Informasi Layanan Mandiri 24 Jam (KN-04, KF-05, KN-06)
Route::get('/system/operational-status', [AnalyticsAndConfigController::class, 'operationalStatus']);
Route::get('/auth/demo-accounts', [AuthController::class, 'demoAccounts']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/faqs', [FaqController::class, 'index']);
Route::get('/faqs/categories', [FaqController::class, 'categories']);
Route::get('/faqs/{slugOrId}', [FaqController::class, 'show']);

// 2. Endpoint Terautentikasi (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Profil, Bahasa (KN-06), dan Logout
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::patch('/auth/locale', [AuthController::class, 'updateLocale']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // KF-01: Widget Bantuan di dalam Halaman SPADA
    Route::post('/widget/open', [WidgetController::class, 'openWidget']);
    Route::get('/widget/bootstrap', [WidgetController::class, 'openWidget']);

    // KF-04: Notifikasi Saat Status Laporan Berubah
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    // KF-05 & KF-06: AI Chatbot & Alih ke Petugas Manusia (Tabel 2.23: Mahasiswa, Dosen, Petugas L1, Admin L2)
    Route::middleware('rbac:use_chatbot_and_create_ticket')->group(function () {
        Route::post('/chatbot/sessions', [ChatbotController::class, 'startSession']);
        Route::get('/chatbot/sessions/{sessionUuid}', [ChatbotController::class, 'showSession']);
        Route::post('/chatbot/sessions/{sessionUuid}/messages', [ChatbotController::class, 'sendMessage']);
        Route::post('/chatbot/sessions/{sessionUuid}/handover', [ChatbotController::class, 'handoverToOfficer']);
        Route::post('/chatbot/messages/{messageId}/feedback', [ChatbotController::class, 'feedback']);

        // KF-07: Klasifikasi Kategori & Prioritas Otomatis + Pembuatan Tiket
        Route::post('/tickets/classify-preview', [TicketController::class, 'previewClassification']);
        Route::post('/tickets', [TicketController::class, 'store']);
    });

    // KF-03: Pelacakan Status Laporan & Riwayat Penanganan (Tabel 2.23: Mahasiswa, Dosen, Petugas L1, Admin L2)
    Route::middleware('rbac:view_own_tickets')->group(function () {
        Route::get('/tickets', [TicketController::class, 'index']);
        Route::get('/tickets/{ticketIdentifier}', [TicketController::class, 'show']);
        Route::post('/tickets/{ticketIdentifier}/replies', [TicketController::class, 'addReply']);
    });

    // Tabel 2.23: Mengubah Status, Membalas & Eskalasi Tiket (Khusus Petugas L1 & Admin L2)
    Route::middleware('rbac:update_status_and_reply_ticket')->group(function () {
        Route::patch('/tickets/{ticketIdentifier}/status', [TicketController::class, 'updateStatus']);
        Route::post('/tickets/{ticketIdentifier}/escalate', [TicketController::class, 'escalateToL2']);
    });

    // Tabel 2.23: Mengelola FAQ (Petugas L1 [Terbatas: Tambah/Edit] & Admin L2 [Penuh])
    Route::middleware('rbac:manage_faq')->group(function () {
        Route::post('/faqs', [FaqController::class, 'store']);
        Route::put('/faqs/{id}', [FaqController::class, 'update']);
        Route::patch('/faqs/{id}', [FaqController::class, 'update']);
    });

    // Tabel 2.23: Hak Penuh FAQ (Hapus FAQ & Kelola Kategori - Khusus Admin L2)
    Route::middleware('rbac:manage_faq_full')->group(function () {
        Route::delete('/faqs/{id}', [FaqController::class, 'destroy']);
        Route::post('/faqs/categories', [FaqController::class, 'storeCategory']);
    });

    // Tabel 2.23 & KN-05: Dashboard Analitik dengan Identitas Disamarkan (Petugas L1, Admin L2, Pimpinan)
    Route::middleware('rbac:view_analytics')->group(function () {
        Route::get('/analytics/dashboard', [AnalyticsAndConfigController::class, 'dashboard']);
    });

    // Riwayat interaksi mahasiswa terhadap Chatbot & detail transkrip (Khusus Petugas L1 & Admin L2)
    Route::middleware('rbac:view_all_tickets')->group(function () {
        Route::get('/analytics/chatbot-interactions', [AnalyticsAndConfigController::class, 'chatbotInteractions']);
    });

    // Tabel 2.23: Mengatur Konfigurasi SLA dan Sistem (Khusus Admin L2)
    Route::middleware('rbac:manage_system_config')->group(function () {
        Route::get('/system/settings', [AnalyticsAndConfigController::class, 'getSettings']);
        Route::put('/system/settings', [AnalyticsAndConfigController::class, 'updateSettings']);
        Route::patch('/system/settings', [AnalyticsAndConfigController::class, 'updateSettings']);
    });
});
