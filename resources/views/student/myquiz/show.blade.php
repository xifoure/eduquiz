@extends('layouts.student')

@section('title', 'EduQuiz - ' . $quiz->quiz_name)

@section('content')

{{-- LOGIKA HITUNG DATA --}}
@php
    $totalAttempts = $attempts->count();
    $finishedCount = $attempts->where('is_finished', 1)->count();
    $hasOngoing = $attempts->where('is_finished', 0)->count() > 0;
    $isRetryExhausted = ($quiz->retry > 0 && $totalAttempts >= $quiz->retry && !$hasOngoing);
@endphp

<div class="bg-[#F8FAFC] min-h-screen font-sans pt-6 pb-20">
    <div class="max-w-[1042px] mx-auto px-6">

        {{-- Link Kembali --}}
        <a href="{{ route('student.myquiz') }}" class="inline-flex items-center gap-2 text-[#6B7280] font-semibold text-sm mb-6 hover:text-[#0B63E5] transition-colors">
            <i class="fa-solid fa-chevron-left text-xs"></i>
            <span>Back to My Quizzes</span>
        </a>

        {{-- 1. HEADER CARD --}}
        <div class="bg-white rounded-2xl p-8 shadow-[0_2px_8px_rgba(0,0,0,0.08)] mb-6 flex flex-col md:flex-row gap-8 items-start border border-gray-100">
            <div class="w-[140px] h-[120px] bg-[#DBEAFE] rounded-xl flex items-center justify-center shrink-0 text-[#0B63E5] text-5xl">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <div class="flex-1">
                <span class="px-3 py-1 bg-indigo-50 text-[#5454FF] rounded-full text-[10px] font-bold uppercase tracking-widest border border-indigo-100 inline-block mb-3">
                    {{ $quiz->category->name ?? 'Umum' }}
                </span>
                <h1 class="text-[#1F2937] text-[28px] font-bold mb-4 leading-tight">{{ $quiz->quiz_name }}</h1>

                <div class="flex flex-col gap-2 text-[#6B7280] text-sm">
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check text-green-600 w-4"></i>
                        <span>Dibuka: <span class="font-medium text-gray-900">
                            {{ \Carbon\Carbon::parse($quiz->start_limit)->translatedFormat('d M Y, H:i') }}
                        </span></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-calendar-xmark text-red-500 w-4"></i>
                        <span>Ditutup: <span class="font-medium text-gray-900">
                            {{ \Carbon\Carbon::parse($quiz->end_limit)->translatedFormat('d M Y, H:i') }}
                        </span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. QUIZ OVERVIEW --}}
        <div class="bg-white rounded-2xl p-8 shadow-[0_2px_8px_rgba(0,0,0,0.08)] mb-6 border border-gray-100">
            <h2 class="text-[#1F2937] text-xl font-bold mb-4">Quiz Overview</h2>
            <p class="text-[#6B7280] text-[15px] leading-relaxed mb-8 max-w-3xl">
                {{ $quiz->description ?? 'Tidak ada deskripsi.' }}
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-[#F9FAFB] border border-[#E5E7EB] rounded-[12px] p-4 flex items-center gap-4">
                    <div class="w-10 h-10 bg-white shadow-sm text-[#0B63E5] rounded-lg flex items-center justify-center text-lg">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <div class="text-[#9CA3AF] text-[10px] font-bold uppercase mb-0.5">Jumlah Soal</div>
                        <div class="text-[#1F2937] font-bold text-sm">{{ $quiz->question_count ?? '-' }} Soal</div>
                    </div>
                </div>

                <div class="bg-[#F9FAFB] border border-[#E5E7EB] rounded-[12px] p-4 flex items-center gap-4">
                    <div class="w-10 h-10 bg-white shadow-sm text-[#0B63E5] rounded-lg flex items-center justify-center text-lg">
                        <i class="fa-regular fa-hourglass-half"></i>
                    </div>
                    <div>
                        <div class="text-[#9CA3AF] text-[10px] font-bold uppercase mb-0.5">Durasi Pengerjaan</div>
                        <div class="text-[#1F2937] font-bold text-sm">
                            {{ $quiz->duration_display ?? ($quiz->duration . ' Menit') }}
                        </div>
                    </div>
                </div>

                <div class="bg-[#F9FAFB] border border-[#E5E7EB] rounded-[12px] p-4 flex items-center gap-4">
                    <div class="w-10 h-10 bg-white shadow-sm text-[#0B63E5] rounded-lg flex items-center justify-center text-lg">
                        <i class="fa-solid fa-rotate-left"></i>
                    </div>
                    <div>
                        <div class="text-[#9CA3AF] text-[10px] font-bold uppercase mb-0.5">Percobaan</div>
                        <div class="text-[#1F2937] font-bold text-sm">
                            @if(empty($quiz->retry) || $quiz->retry == 0)
                                <span class="text-green-600">Unlimited</span> ({{ $totalAttempts }}x)
                            @else
                                <span class="{{ $totalAttempts >= $quiz->retry ? 'text-red-600' : 'text-blue-600' }}">
                                    {{ $totalAttempts }}
                                </span> / {{ $quiz->retry }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. RINGKASAN RIWAYAT (TABEL) --}}
        @if($attempts->count() > 0)
        <div class="bg-white rounded-2xl p-8 shadow-[0_2px_8px_rgba(0,0,0,0.08)] mb-6 border border-gray-100">
            <h2 class="text-xl font-bold text-[#1F2937] mb-6 flex items-center gap-3">
                <i class="fa-solid fa-clock-rotate-left text-blue-600"></i>
                Ringkasan Pengerjaan
            </h2>

            <div class="overflow-hidden border border-gray-200 rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-4 border-b border-gray-200">Percobaan Ke</th>
                            <th class="px-6 py-4 border-b border-gray-200">Tanggal</th>
                            <th class="px-6 py-4 border-b border-gray-200 text-center">Status</th>
                            <th class="px-6 py-4 border-b border-gray-200 text-center">Nilai & Review</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($attempts as $attempt)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-gray-800 font-bold">
                                #{{ $attempt->user_retry }}
                            </td>

                            <td class="px-6 py-4 text-gray-600 text-sm">
                                {{ \Carbon\Carbon::parse($attempt->created_at)->translatedFormat('d M Y, H:i') }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($attempt->is_finished)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        <i class="fa-solid fa-check text-[10px]"></i> Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                        <i class="fa-solid fa-spinner text-[10px]"></i> Ongoing
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($attempt->is_finished)
                                    <div class="flex items-center justify-center gap-4">
                                        <div class="text-right">
                                            <span class="text-lg font-bold {{ $attempt->final_score >= 70 ? 'text-green-600' : 'text-red-500' }}">
                                                {{ $attempt->final_score }}
                                            </span>
                                            <span class="text-xs text-gray-400">/ 100</span>
                                        </div>
                                        <div class="h-6 w-px bg-gray-200"></div>
                                        <a href="{{ route('student.myquiz.review', $attempt->id) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg text-xs font-semibold transition-colors border border-blue-200"
                                           title="Lihat Detail Jawaban">
                                            <i class="fa-regular fa-eye"></i>
                                            Review
                                        </a>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- 4. FOOTER ACTION --}}
        <div class="bg-white rounded-2xl p-8 shadow-[0_2px_8px_rgba(0,0,0,0.08)] border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">

            <div class="flex items-start gap-4 max-w-xl">
                @if($isRetryExhausted)
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shrink-0 text-gray-500 mt-1">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div class="text-sm leading-relaxed text-gray-500">
                        <strong class="text-gray-700 uppercase block mb-1">Kesempatan Habis</strong>
                        Anda telah menggunakan semua kesempatan untuk mengerjakan kuis ini.
                    </div>
                @else
                    {{-- Info Standar Token --}}
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center shrink-0 text-blue-500 mt-1">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div class="text-sm leading-relaxed text-gray-500">
                        <strong class="text-blue-600 uppercase block mb-1">Token Diperlukan:</strong>
                        Silakan masukkan token yang diberikan pengawas untuk memulai atau mengulang ujian.
                    </div>
                @endif
            </div>

            <div class="flex gap-4 w-full md:w-auto">
                <a href="{{ route('student.myquiz') }}" class="flex-1 md:flex-none px-8 py-3.5 bg-white border border-gray-300 rounded-xl text-gray-600 font-bold text-sm hover:bg-gray-50 text-center transition-colors">
                    Kembali
                </a>

                @if(!$isRetryExhausted)
                    @if($hasOngoing)
                        {{-- LANJUTKAN KUIS (Langsung Link) --}}
                        <a href="{{ route('student.myquiz.attempt', $quiz->id) }}" class="flex-1 md:flex-none px-10 py-3.5 bg-yellow-500 text-white rounded-xl font-bold text-sm shadow-lg hover:bg-yellow-600 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-play text-xs"></i>
                            <span>Lanjutkan Kuis</span>
                        </a>
                    @else
                        {{-- MULAI/KERJAKAN LAGI (Buka Modal Token) --}}
                        <button onclick="openTokenModal()" class="flex-1 md:flex-none px-10 py-3.5 bg-gradient-to-r from-[#2563EB] to-[#3B82F6] rounded-xl text-white font-bold text-sm shadow-lg shadow-blue-100 hover:shadow-blue-200 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock text-xs"></i>
                            <span>
                                {{ $finishedCount > 0 ? 'Kerjakan Lagi' : 'Mulai Kuis' }}
                            </span>
                        </button>                    @endif
                @endif
            </div>
        </div>

    </div>
</div>

{{-- MODAL INPUT TOKEN --}}
<div id="token-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeTokenModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
            
            {{-- Form Token --}}
            <form action="{{ route('student.myquiz.verify_token', $quiz->id) }}" method="POST">
                @csrf
                
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fa-solid fa-key text-blue-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">Masukkan Token Ujian</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 mb-4">
                                    Untuk mengerjakan <strong>{{ $quiz->quiz_name }}</strong>, silakan masukkan token yang valid.
                                </p>
                                
                                <input type="text" name="token" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-center text-2xl font-mono tracking-widest uppercase font-bold text-gray-700 placeholder-gray-300" 
                                    placeholder="XXXXXX" 
                                    required autocomplete="off" maxlength="10" autofocus>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto">
                        Verifikasi & Mulai
                    </button>
                    <button type="button" onclick="closeTokenModal()" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                        Batal
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- JAVASCRIPT: MODAL & SWEETALERT --}}
<script>
    function openTokenModal() {
        document.getElementById('token-modal').classList.remove('hidden');
    }

    function closeTokenModal() {
        document.getElementById('token-modal').classList.add('hidden');
    }

    // --- LOGIKA SWEETALERT RE-OPEN MODAL ---
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('error'))
            
            // 1. Langsung buka modalnya lagi
            openTokenModal();

            // 2. Tampilkan SweetAlert di atasnya
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#2563EB',
                confirmButtonText: 'Coba Lagi'
            });

        @endif
    });
</script>

@endsection