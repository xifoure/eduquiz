<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;

class BadgeService
{
    /**
     *
     * Menggunakan sistem Leveling: Hapus badge lama, pasang badge baru.
     */
    public static function checkLevelUp(User $user)
    {
        // 1. Hitung Total Poin Siswa
        $currentPoints = $user->userQuizzes()->sum('final_score');

        // 2. Cari Badge Tertinggi yang memenuhi syarat poin
        $highestBadge = Badge::where('min_point', '<=', $currentPoints)
                             ->orderBy('min_point', 'desc')
                             ->first();

        // 3. Update Badge User (Leveling System)
        if ($highestBadge) {

            $currentBadge = $user->badges()->first();


            if (!$currentBadge || $currentBadge->id !== $highestBadge->id) {

            // EKSEKUSI: sync([id]) otomatis menghapus data lama di tabel user_badges
                // dan menggantinya dengan ID badge baru.
                $user->badges()->sync([$highestBadge->id]);

                return true;
            }
        }

        return false;
    }
}
