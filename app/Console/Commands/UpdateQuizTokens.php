<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Quiz;
use Illuminate\Support\Str;

class UpdateQuizTokens extends Command
{
    // Nama yang dipanggil nanti: php artisan quiz:update-tokens
    protected $signature = 'quiz:update-tokens';
    protected $description = 'Update token kuis aktif setiap 15 menit';

    public function handle()
    {
        // Ambil kuis yang sedang aktif saja
        $quizzes = Quiz::where('quiz_status', 'active')->get();

        foreach ($quizzes as $quiz) {
            // Update token jadi 6 karakter acak (huruf/angka)
            $quiz->update([
                'token' => strtoupper(Str::random(6))
            ]);
        }

        $this->info('Berhasil! Semua token kuis aktif telah diperbarui.');
    }
}
