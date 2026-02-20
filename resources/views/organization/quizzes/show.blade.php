@extends('layouts.organization')

@section('content')

<div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]">
    <main class="w-full p-6 md:p-10">

        {{-- Flash Message --}}
        @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        {{-- Header & Tombol Edit --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                {{-- Breadcrumb --}}
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                    <a href="{{ route('quizzes.index') }}" class="hover:text-[#5454FF]">Daftar Kuis</a>
                    <i class="fas fa-chevron-right text-[10px]"></i>
                    <span class="font-bold text-gray-800">Detail Kuis</span>
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $quiz->quiz_name }}</h1>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('quizzes.edit', $quiz->id) }}"
                   class="flex items-center gap-2 px-6 py-3 bg-amber-500 text-white font-black rounded-2xl shadow-lg shadow-amber-100 hover:bg-amber-600 hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-edit"></i>
                    <span>Edit Detail Kuis</span>
                </a>
            </div>
        </div>

        <div class="flex flex-col xl:flex-row gap-8">

            {{-- KOLOM KIRI: INFO KUIS --}}
            <div class="w-full xl:w-1/3 space-y-6">

                {{-- Card Info Utama --}}
                <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-[100px] -mr-4 -mt-4 opacity-50"></div>

                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                {{ $quiz->quiz_status == 'active' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                {{ ucfirst($quiz->quiz_status) }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2 mt-2 text-gray-500 font-medium">
                            <i class="fas {{ $quiz->category->icon ?? 'fa-book' }} text-indigo-400"></i>
                            <span>{{ $quiz->category->name ?? 'Umum' }}</span>
                        </div>

                        <div class="mt-8 space-y-3">
                            {{-- 1. Waktu Mulai --}}
                            <div class="flex items-center justify-between p-3 bg-[#F8F9FD] rounded-2xl">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-emerald-500 shadow-sm"><i class="fas fa-play text-xs"></i></div>
                                    <span class="text-gray-600 font-bold text-sm">Mulai</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-gray-900 font-bold text-sm">{{ \Carbon\Carbon::parse($quiz->start_limit)->format('d M Y') }}</span>
                                    <span class="block text-gray-500 text-xs">{{ \Carbon\Carbon::parse($quiz->start_limit)->format('H:i') }} WIB</span>
                                </div>
                            </div>

                            {{-- 2. Waktu Selesai --}}
                            <div class="flex items-center justify-between p-3 bg-[#F8F9FD] rounded-2xl">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-red-500 shadow-sm"><i class="fas fa-stop text-xs"></i></div>
                                    <span class="text-gray-600 font-bold text-sm">Selesai</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-gray-900 font-bold text-sm">{{ \Carbon\Carbon::parse($quiz->end_limit)->format('d M Y') }}</span>
                                    <span class="block text-gray-500 text-xs">{{ \Carbon\Carbon::parse($quiz->end_limit)->format('H:i') }} WIB</span>
                                </div>
                            </div>

                            {{-- 3. Info Statistik & Sumber --}}
                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-3 bg-[#F8F9FD] rounded-2xl text-center border border-gray-100">
                                    <span class="text-gray-500 text-[10px] font-black uppercase block mb-1">Max Retry</span>
                                    <span class="text-indigo-600 font-extrabold">{{ $quiz->retry }}x</span>
                                </div>
                                <div class="p-3 bg-[#F8F9FD] rounded-2xl text-center border border-gray-100">
                                    <span class="text-gray-500 text-[10px] font-black uppercase block mb-1">Target Soal</span>
                                    <span class="text-indigo-600 font-extrabold">{{ $quiz->question_count }} Item</span>
                                </div>
                            </div>

                            {{-- PERBAIKAN: Menampilkan Sumber Bank Soal (Handle NULL error) --}}
                            <div class="p-4 bg-[#F8F9FD] rounded-2xl border border-gray-100">
                                <span class="text-gray-500 text-[10px] font-black uppercase block mb-2 tracking-widest text-center">Sumber Bank Soal</span>
                                <div class="flex flex-wrap justify-center gap-2">
                                    @php
                                        // Pastikan question_bank_id diubah ke array jika string JSON, atau array kosong jika NULL
                                        $bankIds = is_array($quiz->question_bank_id) ? $quiz->question_bank_id : (json_decode($quiz->question_bank_id, true) ?? []);
                                        $sourceBanks = \App\Models\QuestionBank::whereIn('id', $bankIds)->get();
                                    @endphp

                                    @forelse($sourceBanks as $sb)
                                        <span class="px-3 py-1 bg-white text-indigo-600 text-[10px] font-bold rounded-lg border border-indigo-100 shadow-sm">
                                            <i class="fas fa-database mr-1"></i> {{ $sb->name }}
                                        </span>
                                    @empty
                                        <span class="text-rose-400 text-[10px] font-bold italic">Belum ada bank soal terpilih</span>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Token --}}
                            <div class="mt-4 p-4 bg-indigo-600 rounded-2xl text-center shadow-lg shadow-indigo-100">
                                <span class="text-indigo-100 text-[10px] font-bold uppercase tracking-widest block mb-1">Token Akses</span>
                                <span class="text-white font-black text-2xl tracking-[5px]">{{ $quiz->token }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: DAFTAR SOAL --}}
            <div class="w-full xl:w-2/3">
                <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm min-h-[500px]">

                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h2 class="text-xl font-extrabold text-gray-900">Hasil Generate Soal</h2>
                            <p class="text-gray-500 text-sm">Pratinjau butir soal yang ditarik dari {{ count($sourceBanks) }} Bank Soal.</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        @php
                            // Ambil soal dari semua bank soal yang terpilih
                            $questions = \App\Models\Question::whereIn('question_bank_id', $bankIds)
                                ->when($quiz->question_order == 'random', function($q) {
                                    return $q->inRandomOrder();
                                })
                                ->take($quiz->question_count)
                                ->get();
                        @endphp

                        @forelse($questions as $index => $q)
                            <div class="p-6 rounded-2xl border border-gray-100 bg-[#F8F9FD] hover:bg-white hover:shadow-md transition-all group">
                                <div class="flex justify-between mb-3">
                                    <span class="font-bold text-indigo-500 text-sm">Soal No. {{ $index + 1 }}</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] text-gray-400 font-bold uppercase mr-2">{{ $q->bank->name ?? '' }}</span>
                                    </div>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-4 leading-relaxed">{!! $q->content !!}</h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm text-gray-600">
                                    @foreach($q->answers as $opt)
                                        <div class="flex items-center gap-3 p-3 rounded-xl border {{ $opt->is_correct == 1 ? 'bg-emerald-50 border-emerald-200' : 'bg-white border-gray-100' }}">
                                            <span class="w-6 h-6 flex items-center justify-center rounded font-bold text-[10px] uppercase {{ $opt->is_correct == 1 ? 'bg-emerald-500 text-white' : '' }}">
                                                {{ $opt->option }}
                                            </span>
                                            <span>{{ $opt->content }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center h-64 text-center border-2 border-dashed border-gray-100 rounded-3xl">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-2xl mb-4">
                                    <i class="fas fa-exclamation-circle"></i>
                                </div>
                                <h3 class="text-gray-900 font-bold text-lg">Soal Tidak Ditemukan</h3>
                                <p class="text-gray-500 max-w-sm mt-2">Pastikan Bank Soal yang terpilih memiliki butir soal yang aktif.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@endsection
