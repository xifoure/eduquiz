<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    // Menggunakan fillable lebih aman daripada guarded kosong untuk menghindari mass-assignment vulnerability
    protected $fillable = [
        'question_id',
        'option',     // Label pilihan (A, B, C, D)
        'type',       // text atau image
        'content',    // Isi jawaban atau path gambar
        'is_correct', // Boolean kunci jawaban
    ];

    /**
     * Mendapatkan data Pertanyaan (Question) yang memiliki jawaban ini.
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
