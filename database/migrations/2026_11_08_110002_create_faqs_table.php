<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mendukung KF-05 (Chatbot menjawab pertanyaan umum / FAQ),
     * KN-03 (Jawaban chatbot akurat dan bisa dipercaya),
     * dan KN-06 (Dwibahasa Indonesia dan Inggris)
     */
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_category_id')->nullable()->constrained('ticket_categories')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('question_id');
            $table->string('question_en');
            $table->text('answer_id');
            $table->text('answer_en');
            $table->json('steps_id')->nullable()->comment('Langkah penyelesaian mandiri (Bahasa Indonesia)');
            $table->json('steps_en')->nullable()->comment('Self-service resolution steps (English)');
            $table->json('keywords_id')->comment('Kata kunci pencocokan FAQ Bahasa Indonesia');
            $table->json('keywords_en')->comment('Kata kunci pencocokan FAQ Bahasa Inggris');
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('helpful_count')->default(0);
            $table->unsignedInteger('not_helpful_count')->default(0);
            $table->boolean('is_published')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};

