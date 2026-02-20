<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('user_answers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_quiz_id')->constrained('user_quizzes')->onDelete('cascade'); // Relasi ke Sesi Ujian
        $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');     // Relasi ke Soal
        $table->foreignId('answer_id')->constrained('answers')->onDelete('cascade');         // Relasi ke Opsi Jawaban (A/B/C/D)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_answers');
    }
};
