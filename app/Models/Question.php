<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    // Menggunakan fillable untuk keamanan mass-assignment
    protected $fillable = [
        'question_bank_id',
        'content', // Kolom teks soal (sebelumnya bernama 'question' di controller)
        'type',
        'media_path', // WAJIB TAMBAHKAN INI agar path gambar tersimpan
    ];

    /**
     * Relasi ke Bank Soal (Induk dari Pertanyaan)
     */
    public function bank()
    {
        return $this->belongsTo(QuestionBank::class, 'question_bank_id');
    }

    /**
     * Relasi ke Jawaban (Satu pertanyaan punya banyak pilihan jawaban)
     */
    public function answers()
    {
        // Laravel akan otomatis mencari 'question_id' di tabel answers
        return $this->hasMany(Answer::class);
    }
    // public function options()
    // {
    //     return $this->hasMany(QuestionOption::class);
    // }
}
