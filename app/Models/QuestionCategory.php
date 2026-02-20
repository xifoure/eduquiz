<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class QuestionCategory extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar error BadMethodCallException hilang
    public function user()
    {
        // Menandakan bahwa setiap kategori dimiliki oleh satu User (Admin)
        return $this->belongsTo(User::class, 'user_id');
    }


    protected $fillable = [
        'name',
        'icon',
        'description'
    ];

    public function quizzes()
{
    // Pastikan foreign key-nya sesuai dengan yang ada di tabel quizzes
    return $this->hasMany(Quiz::class, 'quiz_category_id');
}
}
