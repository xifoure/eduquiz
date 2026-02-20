<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\QuestionCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class QuestionCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quizQuestionCategories = [
            'Sejarah',
            'Matematika',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Ilmu Pengetahuan Alam (IPA)',
            'Ilmu Pengetahuan Sosial (IPS)',
            'Geografi',
            'Ekonomi',
            'Sosiologi',
            'PKn / Pancasila',
            'Fisika',
            'Kimia',
            'Biologi',
            'Statistika',
            'Logika Matematika',
            'Teknologi Informasi',
            'Informatika',
            'Pemrograman Dasar',
            'Jaringan Komputer',
            'Keamanan Siber',
            'Agama Islam',
            'Aqidah',
            'Akhlak',
            'Fiqih',
            'Al-Qur’an Hadits',
            'Sejarah Kebudayaan Islam (SKI)',
            'Tauhid',
            'Ibadah',
            'Muamalah',
            'Akhlak Terpuji',
            'Pendidikan Karakter',
            'Psikologi',
            'Kewirausahaan',
            'Manajemen Waktu',
            'Literasi Digital',
            'Seni Budaya',
            'Musik',
            'Seni Rupa',
            'Olahraga',
            'Kesehatan Jasmani',
            'Pengetahuan Umum',
            'Wawasan Kebangsaan',
            'Etika',
            'Lingkungan Hidup',
            'Budaya Lokal'
        ];

        $data = collect($quizQuestionCategories)->map(function ($item) {
            return [
                'name' => $item,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        QuestionCategory::insert($data);
    }
}
