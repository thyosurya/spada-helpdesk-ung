<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mendukung KF-01 (Widget bantuan di dalam SPADA),
     * KF-05 (Chatbot FAQ), KF-06 (Alih ke petugas manusia),
     * KN-03 (Akurasi jawaban), KN-04 (Layanan mandiri luar jam kerja),
     * dan KN-05 (Perlindungan transkrip obrolan).
     */
    public function up(): void
    {
        Schema::create('chatbot_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_uuid')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('spada_page_context')->nullable()->comment('URL atau halaman SPADA tempat widget dibuka (KF-01)');
            $table->string('spada_course_name')->nullable()->comment('Mata kuliah aktif di SPADA saat membuka widget');
            $table->string('locale', 5)->default('id')->comment('id atau en (KN-06)');
            $table->string('status')->default('active')->index()->comment('active, resolved_by_bot, handed_over_to_ticket, closed');
            $table->decimal('last_confidence_score', 5, 4)->nullable()->comment('Tingkat keyakinan jawaban terakhir');
            $table->unsignedBigInteger('escalated_ticket_id')->nullable()->index()->comment('ID Tiket hasil alih ke petugas (KF-06)');
            $table->timestamp('handed_over_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chatbot_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chatbot_session_id')->constrained('chatbot_sessions')->cascadeOnDelete();
            $table->string('sender_type')->comment('user, bot, system');
            $table->text('message_encrypted')->comment('Transkrip pesan terenkripsi sesuai KN-05 (Tabel 2.22 Q34)');
            $table->foreignId('matched_faq_id')->nullable()->constrained('faqs')->nullOnDelete();
            $table->decimal('confidence_score', 5, 4)->nullable()->comment('Skor keyakinan 0.0000 - 1.0000 (Tabel 2.26 IPO KF-05)');
            $table->boolean('suggest_handover')->default(false)->comment('True jika confidence < threshold (KF-06)');
            $table->boolean('is_helpful')->nullable()->comment('Umpan balik akurasi jawaban oleh pengguna (KN-03)');
            $table->json('metadata')->nullable()->comment('Langkah penyelesaian, sumber jawaban, dan kandidat FAQ');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_messages');
        Schema::dropIfExists('chatbot_sessions');
    }
};

