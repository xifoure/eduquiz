@extends('layouts.student')

@section('content')
<div class="min-h-screen bg-[#F3F4F6] relative overflow-hidden">

    {{-- DECORATION BACKGROUND (BLOBS) --}}
    <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-b from-blue-50 to-transparent pointer-events-none"></div>
    <div class="absolute -top-20 -right-20 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
    <div class="absolute top-20 -left-20 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row justify-between items-end gap-4">
            <div>
                <h1 class="text-3xl font-black tracking-tight text-gray-900">
                    My Quizzes 🚀
                </h1>
                <p class="text-gray-500 mt-2 text-sm font-medium">
                    Pantau progres belajar dan hajar ujianmu hari ini!
                </p>
            </div>

            {{-- TIME WIDGET (Optional aesthetic) --}}
            <div class="hidden md:flex items-center gap-2 px-4 py-2 bg-white/60 backdrop-blur-sm rounded-full border border-white/50 shadow-sm text-sm font-semibold text-gray-600">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                {{ now()->format('d M Y') }}
            </div>
        </div>

        {{-- MODERN TABS (FLOATING PILLS) --}}
        <div class="sticky top-4 z-30">
            <div class="bg-white/80 backdrop-blur-md p-1.5 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white/20 inline-flex flex-wrap gap-1">
                @php
                    $tabs = [
                        ['id' => 'all', 'label' => 'All', 'icon' => '⚡'],
                        ['id' => 'active', 'label' => 'Active', 'icon' => '🔥'],
                        ['id' => 'upcoming', 'label' => 'Coming Soon', 'icon' => '⏳'],
                        ['id' => 'completed', 'label' => 'Completed', 'icon' => '✅'],
                        ['id' => 'closed', 'label' => 'Closed', 'icon' => '🔒'],
                    ];
                @endphp

                @foreach ($tabs as $tab)
                    <a href="{{ route('student.myquiz', ['status' => $tab['id']]) }}"
                       class="px-4 py-2.5 text-xs sm:text-sm font-bold rounded-xl transition-all duration-300 ease-out flex items-center gap-2
                       {{ $status === $tab['id']
                            ? 'bg-gray-900 text-white shadow-lg shadow-gray-200 scale-105'
                            : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900' }}">
                       <span>{{ $tab['icon'] }}</span>
                       {{ $tab['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- QUIZ GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse ($quizzes as $quiz)
                @php
                    $history = $quiz->attempt_data;
                    $quizStatus = $quiz->calculated_status;

                    // Tentukan tema warna berdasarkan status
                    if ($history && $history->is_finished) {
                        $theme = 'green';
                        $bgGradient = 'from-green-50 to-white';
                        $borderColor = 'border-green-100';
                    } elseif ($quizStatus === 'active') {
                        $theme = 'blue';
                        $bgGradient = 'from-blue-50 to-white';
                        $borderColor = 'border-blue-200 ring-2 ring-blue-100';
                    } elseif ($quizStatus === 'upcoming') {
                        $theme = 'yellow';
                        $bgGradient = 'from-yellow-50 to-white';
                        $borderColor = 'border-yellow-100';
                    } else {
                        $theme = 'gray';
                        $bgGradient = 'from-gray-50 to-white';
                        $borderColor = 'border-gray-200';
                    }
                @endphp

                <div class="group relative flex flex-col justify-between h-full bg-gradient-to-b {{ $bgGradient }} rounded-[2rem] p-1 border {{ $borderColor }} shadow-[0_2px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_20px_40px_rgb(0,0,0,0.06)] transition-all duration-300 hover:-translate-y-1">

                    {{-- CARD CONTENT CONTAINER --}}
                    <div class="bg-white/60 backdrop-blur-sm rounded-[1.8rem] p-5 h-full flex flex-col relative overflow-hidden">

                        {{-- DECORATION: GLOW EFFECT --}}
                        @if($quizStatus === 'active')
                            <div class="absolute -right-10 -top-10 w-32 h-32 bg-blue-400/20 blur-3xl rounded-full pointer-events-none"></div>
                        @endif

                        {{-- 1. TOP BADGES ROW --}}
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-white border border-gray-100 shadow-sm text-gray-500">
                                {{ $quiz->category->name ?? 'General' }}
                            </span>

                            <div class="flex gap-1">
                                {{-- Point Badge --}}
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-orange-50 text-orange-600 text-[10px] font-bold border border-orange-100" title="Total Poin">
                                    ⭐ {{ $quiz->point_setting ?? 100 }}
                                </span>
                                {{-- Retry Badge --}}
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-purple-50 text-purple-600 text-[10px] font-bold border border-purple-100" title="Kesempatan Mengulang">
                                    🔄 {{ $quiz->retry ?? 1 }}x
                                </span>
                            </div>
                        </div>

                        {{-- 2. HERO SECTION (Icon + Title) --}}
                        <div class="flex items-start gap-4 mb-5">
                            <div class="shrink-0 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-white
                                {{ $theme === 'blue' ? 'bg-blue-100 text-blue-600' : '' }}
                                {{ $theme === 'green' ? 'bg-green-100 text-green-600' : '' }}
                                {{ $theme === 'yellow' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                {{ $theme === 'gray' ? 'bg-gray-100 text-gray-400 grayscale' : '' }}">
                                {{-- Dynamic Icon Logic --}}
                                @if($quiz->category && str_contains(strtolower($quiz->category->name), 'math')) 📐
                                @elseif($quiz->category && str_contains(strtolower($quiz->category->name), 'ipa')) 🧬
                                @elseif($quiz->category && str_contains(strtolower($quiz->category->name), 'inggris')) 🇬🇧
                                @elseif($quiz->category && str_contains(strtolower($quiz->category->name), 'coding')) 💻
                                @else 📝 @endif
                            </div>

                            <div>
                                <h3 class="text-lg font-black text-gray-800 leading-tight group-hover:text-blue-600 transition-colors line-clamp-2">
                                    {{ $quiz->quiz_name }}
                                </h3>
                                <p class="text-xs text-gray-400 mt-1 font-medium flex items-center gap-1">
                                    <span>👤</span> {{ $quiz->user->name ?? 'Guru' }}
                                </p>
                            </div>
                        </div>

                        {{-- 3. DETAIL GRID (Jadwal, Durasi, Soal) --}}
                        <div class="bg-white/50 rounded-xl p-3 border border-gray-100 grid grid-cols-2 gap-y-3 gap-x-2 mb-6">

                            {{-- Start --}}
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase text-gray-400 font-bold mb-0.5">Mulai</span>
                                <span class="text-xs font-semibold text-gray-700 flex items-center gap-1">
                                    📅 {{ $quiz->start_limit->format('d M') }}
                                    <span class="text-[10px] text-gray-400 bg-gray-100 px-1 rounded">{{ $quiz->start_limit->format('H:i') }}</span>
                                </span>
                            </div>

                            {{-- End --}}
                            <div class="flex flex-col border-l border-gray-100 pl-2">
                                <span class="text-[10px] uppercase text-gray-400 font-bold mb-0.5">Selesai</span>
                                <span class="text-xs font-semibold text-gray-700 flex items-center gap-1">
                                    🏁 {{ $quiz->end_limit->format('d M') }}
                                    <span class="text-[10px] text-gray-400 bg-gray-100 px-1 rounded">{{ $quiz->end_limit->format('H:i') }}</span>
                                </span>
                            </div>

                            {{-- Divider --}}
                            <div class="col-span-2 h-px bg-gray-100/80"></div>

                            {{-- Duration --}}
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-[10px]">⏱️</div>
                                <span class="text-xs font-bold text-gray-600">
                                    {{ $quiz->estimasi_durasi }}
                                </span>
                            </div>

                            {{-- Question Count --}}
                            <div class="flex items-center gap-2 pl-2 border-l border-gray-100">
                                <div class="w-6 h-6 rounded-full bg-pink-50 text-pink-500 flex items-center justify-center text-[10px]">❓</div>
                                <span class="text-xs font-bold text-gray-600">
                                    {{ $quiz->question_count ?? '-' }} Soal
                                </span>
                            </div>
                        </div>

                        {{-- 4. ACTION BUTTON AREA --}}
                        <div class="mt-auto">
                            @if ($history && $history->is_finished)
                                <div class="flex items-center justify-between bg-green-50/50 p-3 rounded-xl border border-green-100">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-bold text-green-600 uppercase">Nilai Kamu</span>
                                        <span class="text-2xl font-black text-green-600 leading-none">{{ $history->final_score }}</span>
                                    </div>
                                    <a href="{{ route('student.myquiz.show', $quiz->id) }}" class="px-4 py-2 bg-white text-green-700 text-xs font-bold rounded-lg shadow-sm border border-green-100 hover:bg-green-50 transition">
                                        Review
                                    </a>
                                </div>
                            @elseif ($quizStatus === 'active')
                                <a href="{{ route('student.myquiz.show', $quiz->id) }}" class="group/btn relative w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-gray-900 text-white font-bold text-sm overflow-hidden shadow-lg shadow-blue-900/20 hover:shadow-blue-900/40 transition-all">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-indigo-600 opacity-100 group-hover/btn:opacity-90 transition-opacity"></div>
                                    <span class="relative flex items-center gap-2">
                                        {{ $history ? 'Lanjutkan' : 'Kerjakan Sekarang' }} <span class="group-hover/btn:translate-x-1 transition-transform">🚀</span>
                                    </span>
                                </a>
                            @elseif ($quizStatus === 'upcoming')
                                <div class="w-full py-3 rounded-xl bg-yellow-50 border border-yellow-100 text-yellow-700 text-sm font-bold flex items-center justify-center gap-2 opacity-70 cursor-not-allowed">
                                    🔒 Belum Dibuka
                                </div>
                            @else
                                <div class="w-full py-3 rounded-xl bg-gray-100 border border-gray-200 text-gray-400 text-sm font-bold flex items-center justify-center gap-2 cursor-not-allowed">
                                    ⛔ Waktu Habis
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 shadow-inner">
                        <span class="text-4xl grayscale opacity-50">🛸</span>
                    </div>
                    <h3 class="text-lg font-black text-gray-800">Tidak ada kuis di sini</h3>
                    <p class="text-gray-400 text-sm mt-1">Sepertinya kamu bisa bersantai sejenak!</p>
                </div>
            @endforelse

        </div>
    </div>
</div>

<style>
    /* Custom Animation for Blobs */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>
@endsection
