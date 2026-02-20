<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Quiz extends Model
{
    protected $fillable = [
        'user_id',
        'quiz_category_id',
        'quiz_type_id',
        'quiz_name',
        'question_bank_id',
        'question_order',
        'start_limit',
        'end_limit',
        'question_count',
        'quiz_status',
        'point_setting',
        'retry',
        'token'
    ];

    protected $casts = [
        'question_bank_id' => 'array', // Disimpan sebagai JSON [1, 2, 3]
        'start_limit' => 'datetime',
        'end_limit' => 'datetime',
    ];

    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class, 'quiz_category_id');
    }

    /**
     * Relasi ke Mapel (QuestionCategory)
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(QuestionCategory::class, 'quiz_category_id');
    }

    /**
     * Relasi ke Jenis Ujian (UTS/UAS)
     */
    public function quizType(): BelongsTo
    {
        return $this->belongsTo(QuizCategory::class, 'quiz_type_id');
    }

    /**
     * Relasi ke User (Pembuat Kuis)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Riwayat Pengerjaan
     */
    public function attempts()
    {
        // Ini menghubungkan Quiz ke tabel riwayat/pendaftaran (user_quizzes)
        return $this->hasMany(UserQuiz::class, 'quiz_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * Accessor untuk format datetime-local di Form Edit
     */
    public function getStartLimitFormattedAttribute()
    {
        return $this->start_limit ? $this->start_limit->format('Y-m-d\TH:i') : null;
    }

    public function getEndLimitFormattedAttribute()
    {
        return $this->end_limit ? $this->end_limit->format('Y-m-d\TH:i') : null;
    }

    /**
     * Menghitung Status Secara Real-time (Active/Upcoming/Closed)
     * Menggunakan Carbon::now() untuk akurasi Timezone
     */
    public function getDynamicStatusAttribute()
    {
        // 1. Ambil waktu sekarang sesuai settingan aplikasi (WIB/Jakarta)
        $now = Carbon::now();

        // 2. Pastikan start/end limit ada untuk mencegah error
        if (!$this->start_limit || !$this->end_limit) {
            return 'closed';
        }

        // 3. Logika Perbandingan
        if ($now->lessThan($this->start_limit)) {
            return 'upcoming';
        } elseif ($now->greaterThanOrEqualTo($this->start_limit) && $now->lessThanOrEqualTo($this->end_limit)) {
            return 'active';
        } else {
            return 'closed';
        }
    }

    /**
     * Accessor untuk Durasi dalam Menit
     */
    public function getDurationMinutesAttribute()
    {
        if ($this->start_limit && $this->end_limit) {
            return $this->start_limit->diffInMinutes($this->end_limit);
        }
        return 0;
    }
    /**
     * Accessor Hitung Durasi per Soal (30 Detik/Soal)
     * Panggil di view: $quiz->estimasi_durasi
     */
    public function getEstimasiDurasiAttribute()
    {
        // 1. Ambil jumlah soal, jika kosong anggap 0
        $jumlahSoal = $this->question_count ?? 0;

        // 2. Kalikan 30 detik
        $totalDetik = $jumlahSoal * 30;

        // 3. Konversi ke Menit & Detik yang cantik
        if ($totalDetik < 60) {
            return $totalDetik . ' Detik';
        }

        $menit = floor($totalDetik / 60);
        $detikSisa = $totalDetik % 60;

        $hasil = $menit . ' Menit';

        if ($detikSisa > 0) {
            $hasil .= ' ' . $detikSisa . ' Detik';
        }

        return $hasil;
    }
}
