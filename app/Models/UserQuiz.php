<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserQuiz extends Model
{
    protected $fillable = [
        'user_id',
        'quiz_id',
        'is_finished',
        'final_score',
        'user_retry',
        'total_correct',
        'total_wrong',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
    public function details()
    {
        return $this->hasMany(QuizDetail::class, 'user_quiz_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
