<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'whatsapp_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =========================================================
    // PERBAIKAN RELASI
    // =========================================================
    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class, 'user_id');
    }

    public function organization(): HasOne
    {
        return $this->hasOne(Organization::class, 'user_id');
    }

    /**
     * [TAMBAHAN] Relasi jika user ini adalah ADMIN/PEMILIK organisasi
     */
    public function owned_organization(): HasMany
    {
        return $this->hasMany(Organization::class, 'admin_id');
    }

    /**
     * Relasi agar user tahu dia bergabung di organisasi mana saja
     */
    public function memberOfOrganizations()
    {
        return $this->hasMany(Organization::class, 'user_id');
    }


    // =========================================================
    // RELASI GAMIFIKASI (BARU)
    // =========================================================

    /**
     * Relasi ke Badge (Many-to-Many via user_badges)
     * Penting untuk fungsi sync() di BadgeService
     */
    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges', 'user_id', 'badge_id')
                    ->withTimestamps();
    }

    /**
     * Relasi ke History Kuis (Untuk hitung total poin)
     */
    public function userQuizzes(): HasMany
    {
        return $this->hasMany(UserQuiz::class, 'user_id');
    }

    // =========================================================
    // ACCESSOR (HELPER TAMPILAN)
    // =========================================================

    // Ambil Badge User saat ini (Sistem 1 Level)
    public function getCurrentRankAttribute()
    {
        return $this->badges->first();
    }

    // Ambil Nama Rank (Helper Blade: {{ $user->rank_name }})
    public function getRankNameAttribute()
    {
        return $this->badges->first()?->badge_name ?? 'Belum Ada Rank';
    }

    // Ambil Icon Rank (Helper Blade: {{ $user->rank_image }})
    public function getRankImageAttribute()
    {
        return $this->badges->first()?->image ?? 'fas fa-user';
    }

    // Ambil Warna Rank (Helper Blade: {{ $user->rank_color }})
    public function getRankColorAttribute()
    {
         $category = $this->badges->first()?->category ?? 'Default';
         return match($category) {
             'Yellow' => 'text-amber-600 bg-amber-50 border-amber-200',
             'Blue'   => 'text-blue-600 bg-blue-50 border-blue-200',
             'Green'  => 'text-emerald-600 bg-emerald-50 border-emerald-200',
             'Teal'   => 'text-cyan-600 bg-cyan-50 border-cyan-200',
             'Red'    => 'text-rose-600 bg-rose-50 border-rose-200',
             'Pink'   => 'text-pink-600 bg-pink-50 border-pink-200',
             default  => 'text-gray-600 bg-gray-50 border-gray-200',
         };
    }
}
