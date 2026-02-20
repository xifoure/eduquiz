<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel questions
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();

            // TAMBAHKAN INI: Untuk menyimpan label pilihan (A, B, C, D, dst)
            $table->string('option', 10)->nullable();

            // Fitur Mixed Media (Jawaban bisa Teks atau Gambar)
            $table->enum('type', ['text', 'image'])->default('text');

            // Isi Jawaban (Teks atau Path Gambar)
            $table->text('content');

            // Kunci Jawaban
            $table->boolean('is_correct')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
