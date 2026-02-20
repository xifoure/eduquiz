@extends('layouts.admin')

@section('content')
<main class="w-full p-6 md:p-10">
    {{-- HEADER --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('quizzes.index') }}" class="text-[#5454FF] font-bold flex items-center gap-2 mb-3 hover:underline">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Kuis
            </a>
            <h1 class="text-4xl font-extrabold text-gray-900">{{ $quiz->quiz_name }}</h1>
            <div class="flex items-center gap-3 mt-2">
                <span class="px-4 py-1.5 bg-indigo-50 text-[#5454FF] rounded-full text-sm font-black uppercase">
                    <i class="fas fa-tag mr-1"></i> {{ $quiz->category->name ?? 'Tanpa Kategori' }}
                </span>
                <span class="px-4 py-1.5 {{ $quiz->quiz_status == 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} rounded-full text-sm font-black uppercase">
                    {{ $quiz->quiz_status }}
                </span>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('quizzes.edit', $quiz->id) }}" class="px-6 py-3 bg-amber-500 text-white font-bold rounded-2xl shadow-lg hover:bg-amber-600 transition-all">
                <i class="fas fa-edit mr-2"></i> Edit Kuis
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- PANEL KIRI: INFO DETAIL --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm">
                <h2 class="text-xl font-black text-gray-900 mb-6">Detail Pengaturan</h2>

                <div class="space-y-6">
                    {{-- TOKEN --}}
                    <div class="p-6 bg-[#F8F9FD] rounded-[24px] text-center border-2 border-dashed border-indigo-100">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Token Ujian</p>
                        <span class="text-3xl font-black text-[#5454FF] tracking-[10px]">{{ $quiz->token }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-2xl">
                            <p class="text-[10px] font-black text-gray-400 uppercase">Target Soal</p>
                            <p class="text-lg font-black text-gray-900">{{ $quiz->question_count }} Soal</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-2xl">
                            <p class="text-[10px] font-black text-gray-400 uppercase">Poin Maks</p>
                            <p class="text-lg font-black text-emerald-600">{{ $quiz->point_setting }}</p>
                        </div>
                    </div>

                    <div class="space-y-4 pt-4">
                        <div class="flex items-start gap-4">
                            <div class="h-10 w-10 rounded-xl bg-indigo-50 text-[#5454FF] flex items-center justify-center shrink-0">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase">Waktu Mulai</p>
                                <p class="text-sm font-black text-gray-700">{{ \Carbon\Carbon::parse($quiz->start_limit)->format('d M Y - H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
                                <i class="fas fa-hourglass-end"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase">Waktu Selesai</p>
                                <p class="text-sm font-black text-gray-700">{{ \Carbon\Carbon::parse($quiz->end_limit)->format('d M Y - H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PANEL KANAN: DAFTAR SOAL --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm h-full">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-xl font-black text-gray-900">Daftar Soal Tersedia</h2>
                        <p class="text-sm text-gray-500 mt-1">Mengambil soal dari Bank Soal dengan kategori yang sama.</p>
                    </div>
                    <span class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl font-black text-sm">
                        {{ $questions->count() }} Terdeteksi
                    </span>
                </div>

                @if($questions->count() > 0)
                    <div class="space-y-6">
                        @foreach($questions as $index => $q)
                            <div class="p-6 border border-gray-100 rounded-[28px] hover:shadow-md transition-all">
                                <div class="flex gap-5">
                                    <div class="h-10 w-10 rounded-2xl bg-gray-900 text-white flex items-center justify-center font-black shrink-0 shadow-lg">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-gray-800 font-bold text-lg leading-relaxed mb-4">
                                            {!! $q->content !!}
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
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
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="h-24 w-24 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-folder-open text-4xl text-gray-200"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Belum Ada Soal</h3>
                        <p class="text-gray-400 text-sm max-w-xs mx-auto mt-2">
                            Pastikan kamu sudah mengisi **Bank Soal** yang memiliki kategori yang sama dengan kuis ini.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection
