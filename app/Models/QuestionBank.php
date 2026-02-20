<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QuestionBank extends Model
{
    protected $guarded = [];

    // Otomatis buat Slug saat disimpan
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($bank) {
            $bank->slug = Str::slug($bank->name . '-' . Str::random(5));
        });
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function category()
    {
        return $this->belongsTo(QuestionCategory::class, 'question_category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scope untuk filter Public
    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }
}
