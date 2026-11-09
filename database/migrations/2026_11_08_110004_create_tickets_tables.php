<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mendukung KF-03 (Pelacakan status laporan & riwayat penanganan),
     * KF-04 (Notifikasi saat status laporan berubah),
     * KF-06 (Alih dari chatbot ke petugas),
     * KF-07 (Pengelompokan kategori dan prioritas otomatis),
     * KN-01 (Respon pertama cepat < 15 menit / maks 1 jam untuk kendala mendesak),
     * dan KN-05 (Perlindungan data pribadi & isi percakapan).
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique()->comment('Format SPD-YYYY-XXXX (Tabel 2.26 IPO KF-07)');
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ticket_category_id')->nullable()->constrained('ticket_categories')->nullOnDelete();
            $table->foreignId('assigned_to_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('chatbot_session_id')->nullable()->constrained('chatbot_sessions')->nullOnDelete();
            $table->string('subject');
            $table->text('description_encrypted')->comment('Isi keluhan terenkripsi sesuai KN-05 (Tabel 2.22 Q34)');
            $table->string('spada_course_context')->nullable()->comment('Konteks mata kuliah/halaman SPADA (KF-01)');
            $table->string('priority')->default('medium')->index()->comment('urgent, high, medium, low (KF-07)');
            $table->string('priority_reason')->nullable()->comment('Penjelasan aturan klasifikasi prioritas otomatis (KF-07)');
            $table->boolean('auto_classified')->default(true)->comment('Apakah kategori/prioritas ditetapkan otomatis oleh KF-07');
            $table->decimal('classification_confidence', 5, 4)->nullable();
            $table->json('matched_keywords')->nullable()->comment('Kata kunci yang terdeteksi saat klasifikasi KF-07');
            $table->string('status')->default('Submitted')->index()->comment('Submitted, In Review, In Progress, Resolved, Closed (Bab 1.1 & Tabel 2.13)');
            $table->string('support_tier')->default('L1')->index()->comment('L1 (Petugas Helpdesk) atau L2 (Admin Server/Jaringan) - Tabel 2.13');
            $table->text('escalation_note')->nullable()->comment('Kronologi eskalasi dari L1 ke L2 (Tabel 2.13)');
            $table->timestamp('first_response_due_at')->nullable()->comment('Target waktu respon pertama (< 15 menit untuk mendesak - KN-01)');
            $table->timestamp('first_response_max_due_at')->nullable()->comment('Batas maksimal toleransi respon pertama (< 60 menit - KN-01)');
            $table->timestamp('first_responded_at')->nullable()->comment('Waktu petugas pertama kali merespon');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->boolean('submitted_outside_work_hours')->default(false)->comment('Dibuat di luar jam kerja formal (KN-04)');
            $table->timestamps();
        });

        Schema::create('ticket_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('message_encrypted')->comment('Pesan balasan terenkripsi sesuai KN-05');
            $table->boolean('is_internal_note')->default(false)->comment('Catatan internal petugas L1/L2');
            $table->timestamps();
        });

        Schema::create('ticket_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('changed_by_id')->constrained('users')->cascadeOnDelete();
            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->string('support_tier')->default('L1');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->string('type')->comment('status_changed, ticket_replied, ticket_escalated, ticket_created (KF-04)');
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();
            $table->string('title_id');
            $table->string('title_en');
            $table->text('message_id');
            $table->text('message_en');
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_notifications');
        Schema::dropIfExists('ticket_status_histories');
        Schema::dropIfExists('ticket_replies');
        Schema::dropIfExists('tickets');
    }
};

