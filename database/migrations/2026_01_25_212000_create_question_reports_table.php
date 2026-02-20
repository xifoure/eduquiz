<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Pelapor
            $table->foreignId('question_bank_id')->constrained()->cascadeOnDelete(); // Bank Soal Bermasalah

            // Alasan Laporan
            $table->text('reason');

            // Status Laporan
            $table->enum('status', ['pending', 'resolved', 'dismissed'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_reports');
    }
};
