<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mendukung KF-07 (Pengelompokan kategori dan prioritas laporan otomatis)
     * & KN-06 (Dwibahasa Indonesia dan Inggris)
     */
    public function up(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_id');
            $table->string('name_en');
            $table->text('description_id')->nullable();
            $table->text('description_en')->nullable();
            $table->string('default_priority')->default('medium')->comment('urgent, high, medium, low');
            $table->json('keywords_id')->comment('Kata kunci Bahasa Indonesia untuk klasifikasi otomatis KF-07');
            $table->json('keywords_en')->comment('Kata kunci Bahasa Inggris untuk klasifikasi otomatis KF-07');
            $table->unsignedInteger('sla_first_response_minutes')->default(15)->comment('Target respon pertama KN-01');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_categories');
    }
};

