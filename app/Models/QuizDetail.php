<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizDetail extends Model
{
    protected $fillable = [
        'user_quiz_id',
        'question_id',
        'answer_id',
        'user_answer',
        'start_limit',
        'end_limit',
        'score',
        'point',
    ];
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }
}
