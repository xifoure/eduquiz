<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\QuizCategory;

class QuizCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quizCategories = [
            'UTS',
            'UAS',
            'UH',
            'Tugas'
        ];

        $data = collect($quizCategories)->map(function ($item) {
            return [
                'name' => $item,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        QuizCategory::insert($data);
    }
}
