<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {

        Badge::create([
            'badge_name'  => 'First Step',
            'min_point'   => 0,
            'max_point'   => 50,
            'image'       => 'fas fa-star',
            'category'    => 'Yellow',
            'description' => 'Badge untuk pemula yang baru memulai perjalanan.',
        ]);

        Badge::create([
            'badge_name'  => 'Quick Learner',
            'min_point'   => 51,
            'max_point'   => 150,
            'image'       => 'fas fa-bolt',
            'category'    => 'Blue',
            'description' => 'Diberikan kepada siswa yang belajar dengan cepat.',
        ]);

        Badge::create([
            'badge_name'  => 'Perfect Scorer',
            'min_point'   => 151,
            'max_point'   => 300,
            'image'       => 'fas fa-bullseye',
            'category'    => 'Green',
            'description' => 'Mencapai skor sempurna dalam berbagai kuis.',
        ]);

        Badge::create([
            'badge_name'  => 'Champion',
            'min_point'   => 301,
            'max_point'   => 500,
            'image'       => 'fas fa-crown',
            'category'    => 'Teal',
            'description' => 'Juara sejati dengan perolehan poin tinggi.',
        ]);

        Badge::create([
            'badge_name'  => 'On Fire',
            'min_point'   => 501,
            'max_point'   => 800,
            'image'       => 'fas fa-fire',
            'category'    => 'Red',
            'description' => 'Semangat belajar yang membara dan konsisten.',
        ]);

        Badge::create([
            'badge_name'  => 'Quiz Master',
            'min_point'   => 801,
            'max_point'   => 1000,
            'image'       => 'fas fa-trophy',
            'category'    => 'Pink',
            'description' => 'Tingkat tertinggi penguasaan materi kuis.',
        ]);
    }
}
