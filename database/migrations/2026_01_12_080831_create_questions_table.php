<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_id')->constrained('question_banks')->cascadeOnDelete();

            // Tipe soal: Pilihan ganda, Isian, dll
            $table->enum('type', ['single_choice', 'multiple_choice'])->default('single_choice');

            // Isi Pertanyaan (LongText untuk HTML/Rumus)
            $table->longText('content')->nullable();

            // Media Pertanyaan (Gambar/Audio)
            $table->string('media_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
