@extends('layouts.student')

@section('title', 'Review Quiz')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen font-sans pb-20 pt-24">

    {{-- Main Container (Width 1042px sesuai desain) --}}
    <div class="max-w-[1042px] mx-auto px-4">

        {{-- LINK KEMBALI --}}
        <a href="{{ route('student.myquiz.show', $attempt->quiz_id) }}" class="inline-flex items-center gap-2 text-[#6B7280] font-semibold text-sm mb-6 hover:text-[#0B63E5] transition-colors">
            <i class="fa-solid fa-chevron-left text-xs"></i>
            <span>Back to Quiz Details</span>
        </a>

        {{-- 1. HEADER SCORE CARD --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-6 flex flex-col md:flex-row justify-between items-center gap-8">

            {{-- Info Kiri --}}
            <div class="flex-1">
                <h1 class="text-[#1E293B] font-bold text-[27px] mb-2">Hasil Exam</h1>
                <p class="text-[#64748B] text-[13px]">
                    Tanggal Ujian: {{ \Carbon\Carbon::parse($attempt->created_at)->translatedFormat('l, d F Y \p\u\k\u\l H.i') }}
                </p>
            </div>

            {{-- Info Kanan (Score Box) --}}
            <div class="bg-[#F8FAFC] rounded-xl px-8 py-5 flex items-center gap-8">

                {{-- Total Soal --}}
                <div class="flex flex-col items-center gap-2">
                    <span class="text-[#64748B] text-xs font-semibold uppercase">Total Soal</span>
                    <span class="text-[#1E293B] text-2xl font-bold">{{ $details->count() }}</span>
                </div>

                {{-- Divider --}}
                <div class="w-px h-12 bg-gray-200"></div>

                {{-- Score --}}
                <div class="flex flex-col items-center gap-2">
                    <span class="text-[#64748B] text-xs font-semibold uppercase">Score</span>
                    <span class="text-[#2563EB] text-2xl font-bold">{{ $attempt->final_score }}</span>
                </div>
            </div>

        </div>

        {{-- STATUS BAR (LULUS/TIDAK) --}}
        @if($attempt->final_score >= 70)
            <div class="bg-[#DCFCE7] border border-[#86EFAC] rounded-xl py-4 px-6 mb-6 text-center">
                <span class="text-[#16A34A] font-semibold text-sm">
                    Selamat! Anda telah lulus dari ujian ini.
                </span>
            </div>
        @else
            <div class="bg-[#FEF2F2] border border-[#FECACA] rounded-xl py-4 px-6 mb-6 text-center">
                <span class="text-[#DC2626] font-semibold text-sm">
                    Mohon maaf, nilai Anda belum memenuhi standar kelulusan.
                </span>
            </div>
        @endif

        {{-- 2. LIST SOAL & PEMBAHASAN --}}
        <div class="space-y-6">
            @foreach($details as $index => $detail)

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

                {{-- Header Soal --}}
                <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
                    <div class="bg-[#F1F5F9] rounded-lg px-3 py-1.5">
                        <span class="text-[#1E293B] text-xs font-bold">Soal {{ $index + 1 }}</span>
                    </div>

                    {{-- Badge Status Jawaban --}}
                    @if($detail->score > 0)
                        <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Benar</span>
                    @else
                        <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded">Salah</span>
                    @endif
                </div>

                {{-- Pertanyaan --}}
                <div class="text-[#1E293B] font-semibold text-[15px] mb-6 leading-relaxed">
                    {{ $detail->question->content ?? $detail->question->question_text }}
                </div>

                {{-- Pilihan Jawaban --}}
                <div class="space-y-3">
                    @foreach($detail->question->answers as $optIndex => $option)
                        @php
                            $letters = ['A', 'B', 'C', 'D', 'E'];
                            $letter = $letters[$optIndex] ?? '?';

                            // LOGIKA WARNA (Sesuai Desain Anda)
                            // 1. Jika ini jawaban user DAN benar -> Hijau
                            // 2. Jika ini jawaban user DAN salah -> Merah
                            // 3. Jika ini jawaban benar (tapi user tidak pilih) -> Outline Hijau (opsional, untuk memberi tahu jawaban benar)

                            $containerClass = "bg-[#FAFAFA] border-gray-200"; // Default (Abu-abu)
                            $badgeClass = "bg-white border-gray-300 text-gray-500";
                            $textClass = "text-gray-500";

                            // Cek Jawaban User
                            $isUserAnswer = ($detail->answer_id == $option->id);
                            $isCorrectOption = ($option->is_correct == 1);

                            if ($isUserAnswer) {
                                if ($isCorrectOption) {
                                    // User Jawab BENAR (Desain Hijau)
                                    $containerClass = "bg-[#DCFCE7] border-[#86EFAC]";
                                    $badgeClass = "bg-[#16A34A] border-[#16A34A] text-white";
                                    $textClass = "text-[#15803D] font-bold";
                                } else {
                                    // User Jawab SALAH (Desain Merah)
                                    $containerClass = "bg-[#FEE2E2] border-[#FCA5A5]";
                                    $badgeClass = "bg-[#DC2626] border-[#DC2626] text-white";
                                    $textClass = "text-[#B91C1C] font-bold";
                                }
                            } elseif ($isCorrectOption && !$isUserAnswer) {
                                // Jawaban Benar yang TIDAK dipilih user (Opsional: Kasih highlight dikit)
                                $containerClass = "bg-[#F0FDF4] border-dashed border-[#86EFAC]";
                                $badgeClass = "bg-white border-[#16A34A] text-[#16A34A]";
                                $textClass = "text-[#16A34A]";
                            }
                        @endphp

                        <div class="flex items-center p-3 border rounded-lg {{ $containerClass }}">
                            {{-- Badge Huruf --}}
                            <div class="w-7 h-7 flex items-center justify-center rounded-full border text-xs font-bold mr-3 shrink-0 {{ $badgeClass }}">
                                {{ $letter }}
                            </div>
                            {{-- Teks Jawaban --}}
                            <span class="text-sm {{ $textClass }}">
                                {{ $option->answer_text ?? $option->content }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- KUNCI JAWABAN (Muncul jika salah) --}}
                @if($detail->score == 0)
                    @php
                        $correctAnswer = $detail->question->answers->where('is_correct', 1)->first();
                    @endphp
                    @if($correctAnswer)
                    <div class="mt-4 bg-[#FFFBEB] border border-[#FDE68A] rounded-lg p-3">
                        <p class="text-[#78350F] text-xs">
                            <i class="fa-solid fa-lightbulb mr-1"></i>
                            Jawaban yang benar adalah: <strong>{{ $correctAnswer->answer_text ?? $correctAnswer->content }}</strong>
                        </p>
                    </div>
                    @endif
                @endif

            </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
