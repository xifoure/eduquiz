@extends('layouts.organization')

@section('content')
<div class="flex flex-col flex-1 h-full overflow-hidden bg-slate-50 relative">
    {{-- Decorative Background Elements --}}
    <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-indigo-50/50 to-transparent pointer-events-none"></div>

    {{-- Main Content Scrollable Area --}}
    <main class="flex-1 overflow-y-auto custom-scrollbar p-6 md:p-8 relative z-10">
        <div class="max-w-7xl mx-auto">

            {{-- Header Modern --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
                <div>
                    <nav class="flex items-center gap-2 text-sm font-medium text-slate-500 mb-3">
                        <a href="{{ route('quizzes.index') }}" class="hover:text-indigo-600 transition-colors">Daftar Kuis</a>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
                        <span class="text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md text-xs font-bold tracking-wide uppercase">Buat Baru</span>
                    </nav>
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white rounded-lg shadow-sm border border-indigo-100 text-indigo-600">
                            <i class="fas fa-magic text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Setup Kuis ⚡</h1>
                            <p class="text-slate-500 text-sm mt-0.5">Konfigurasi parameter dan bank soal untuk kuis baru.</p>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-3 w-full md:w-auto">
                    <a href="{{ route('quizzes.index') }}" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-white hover:border-slate-300 hover:text-slate-800 hover:shadow-sm transition-all text-sm text-center flex items-center justify-center">
                        Batal
                    </a>
                    <button type="button" onclick="document.getElementById('createQuizForm').submit()" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 hover:-translate-y-0.5 transition-all text-sm flex items-center justify-center gap-2 group">
                        <i class="fas fa-save group-hover:scale-110 transition-transform"></i> Simpan Kuis
                    </button>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-xl flex gap-4 items-start shadow-sm animate-fade-in-down">
                    <div class="p-2 bg-red-100 rounded-full text-red-600 shrink-0">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-red-800 text-sm mb-1">Terjadi Kesalahan Validasi</h4>
                        <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('quizzes.store') }}" method="POST" id="createQuizForm" autocomplete="off">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    {{-- LEFT COLUMN: Settings --}}
                    <div class="lg:col-span-4 space-y-6 sticky top-6">

                        {{-- Card 1: Detail Kuis --}}
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] hover:shadow-lg transition-shadow duration-300">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-50">
                                <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 text-sm">
                                    <i class="fas fa-sliders-h"></i>
                                </div>
                                <h3 class="font-bold text-slate-800">Pengaturan Dasar</h3>
                            </div>

                            <div class="space-y-6">
                                {{-- Nama Kuis --}}
                                <div class="group">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 group-focus-within:text-indigo-600 transition-colors">Nama Kuis <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <i class="fas fa-pen absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                        <input type="text"
                                               name="quiz_name"
                                               value="{{ old('quiz_name') }}"
                                               required
                                               placeholder="Contoh: UTS Semester Ganjil"
                                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all text-sm font-semibold text-slate-700 placeholder:text-slate-400 truncate">
                                    </div>
                                </div>

                                {{-- Mata Pelajaran (Searchable Dropdown) --}}
                                <div class="relative z-30 group">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 group-focus-within:text-indigo-600 transition-colors">Mata Pelajaran <span class="text-red-500">*</span></label>
                                    <div class="custom-dropdown w-full" id="dropdown-category">
                                        <input type="hidden" name="quiz_category_id" id="hidden-category-id" value="{{ old('quiz_category_id') }}" required>

                                        {{-- Trigger Button --}}
                                        <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-4 py-3 bg-white border border-slate-200 rounded-xl hover:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all text-left shadow-sm">
                                            <div class="flex items-center gap-3 overflow-hidden">
                                                <div class="w-6 h-6 rounded bg-orange-100 flex items-center justify-center text-orange-600 text-[10px] shrink-0">
                                                    <i class="fas fa-book"></i>
                                                </div>
                                                <span class="text-sm font-semibold text-slate-500 select-label truncate">Pilih Mapel...</span>
                                            </div>
                                            <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200 arrow-icon"></i>
                                        </button>

                                        {{-- Dropdown Menu --}}
                                        <div class="dropdown-menu hidden absolute top-full left-0 w-full mt-2 bg-white rounded-xl shadow-2xl border border-slate-100 overflow-hidden z-50 ring-1 ring-black/5 animate-fade-in-up">
                                            <div class="p-2 border-b border-slate-50 bg-slate-50/50">
                                                <div class="relative">
                                                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                                    <input type="text" class="dropdown-search w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" placeholder="Cari mapel...">
                                                </div>
                                            </div>
                                            <div class="max-h-[200px] overflow-y-auto custom-scrollbar p-1 options-list">
                                                @foreach($categories as $cat)
                                                    <div class="dropdown-item px-3 py-2.5 rounded-lg hover:bg-indigo-50 cursor-pointer flex items-center justify-between group transition-colors"
                                                         data-value="{{ $cat->id }}" data-label="{{ $cat->name }}">
                                                        <span class="text-sm text-slate-600 group-hover:text-indigo-700 font-medium">{{ $cat->name }}</span>
                                                        <i class="fas fa-check text-indigo-600 text-xs opacity-0 transition-opacity check-icon"></i>
                                                    </div>
                                                @endforeach
                                                <div class="hidden no-results p-4 text-center text-xs text-slate-400 italic">Mapel tidak ditemukan</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tipe Ujian --}}
                                <div class="relative z-20 group">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 group-focus-within:text-indigo-600 transition-colors">Tipe Ujian <span class="text-red-500">*</span></label>
                                    <div class="custom-dropdown w-full" id="dropdown-type">
                                        <input type="hidden" name="quiz_type_id" value="{{ old('quiz_type_id') }}" required>
                                        <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-4 py-3 bg-white border border-slate-200 rounded-xl hover:border-indigo-400 focus:ring-4 focus:ring-indigo-500/10 transition-all text-left shadow-sm">
                                            <div class="flex items-center gap-3 overflow-hidden">
                                                <div class="w-6 h-6 rounded bg-emerald-100 flex items-center justify-center text-emerald-600 text-[10px] shrink-0">
                                                    <i class="fas fa-tag"></i>
                                                </div>
                                                <span class="text-sm font-semibold text-slate-500 select-label truncate">Pilih Tipe...</span>
                                            </div>
                                            <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-200 arrow-icon"></i>
                                        </button>
                                        <div class="dropdown-menu hidden absolute top-full left-0 w-full mt-2 bg-white rounded-xl shadow-2xl border border-slate-100 overflow-hidden z-50 ring-1 ring-black/5 animate-fade-in-up">
                                            <div class="p-1 max-h-[200px] overflow-y-auto custom-scrollbar">
                                                @foreach($quizCategories as $qCat)
                                                    <div class="dropdown-item px-3 py-2.5 rounded-lg hover:bg-indigo-50 cursor-pointer flex items-center justify-between group"
                                                         data-value="{{ $qCat->id }}" data-label="{{ $qCat->name }}">
                                                        <span class="text-sm text-slate-600 group-hover:text-indigo-700 font-medium">{{ $qCat->name }}</span>
                                                        <i class="fas fa-check text-indigo-600 text-xs opacity-0 transition-opacity check-icon"></i>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Card 2: Waktu --}}
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] hover:shadow-lg transition-shadow duration-300">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-50">
                                <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-sm">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h3 class="font-bold text-slate-800">Waktu & Sesi</h3>
                            </div>

                            <div class="grid grid-cols-1 gap-4 mb-6">
                                {{-- INPUT WAKTU MULAI --}}
                                <div class="relative group cursor-pointer" onclick="document.getElementById('start_limit').showPicker()">
                                    <div class="absolute inset-0 bg-indigo-50/50 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                    <div class="relative p-3 border border-slate-200 rounded-xl bg-white group-hover:border-indigo-400 transition-all shadow-sm flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-100">
                                            <i class="fas fa-hourglass-start"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5 group-hover:text-indigo-600 transition-colors truncate">Waktu Mulai</label>
                                            <input type="datetime-local" id="start_limit" name="start_limit" value="{{ old('start_limit') }}" required class="block w-full border-0 p-0 text-sm font-bold text-slate-800 bg-transparent focus:ring-0 cursor-pointer" style="color-scheme: light;">
                                        </div>
                                        <div class="text-slate-300 group-hover:text-indigo-500 transition-colors shrink-0">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                    </div>
                                </div>

                                {{-- INPUT WAKTU SELESAI --}}
                                <div class="relative group cursor-pointer" onclick="document.getElementById('end_limit').showPicker()">
                                    <div class="absolute inset-0 bg-red-50/50 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                    <div class="relative p-3 border border-slate-200 rounded-xl bg-white group-hover:border-red-400 transition-all shadow-sm flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center shrink-0 border border-red-100">
                                            <i class="fas fa-hourglass-end"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5 group-hover:text-red-600 transition-colors truncate">Waktu Selesai</label>
                                            <input type="datetime-local" id="end_limit" name="end_limit" value="{{ old('end_limit') }}" required class="block w-full border-0 p-0 text-sm font-bold text-slate-800 bg-transparent focus:ring-0 cursor-pointer" style="color-scheme: light;">
                                        </div>
                                        <div class="text-slate-300 group-hover:text-red-500 transition-colors shrink-0">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Kesempatan Mengulang --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Kesempatan Mengulang</label>
                                <div class="flex items-center bg-slate-50 rounded-xl p-1 border border-slate-200 w-full justify-between sm:w-fit sm:justify-start">
                                    <button type="button" onclick="decrementRetry()" class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-300 shadow-sm transition-all active:scale-95 flex items-center justify-center">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="retryInput" name="retry" value="{{ old('retry', 1) }}" min="1" readonly class="h-10 w-16 text-center border-none bg-transparent text-lg font-bold text-slate-800 focus:ring-0 p-0 cursor-default">
                                    <button type="button" onclick="incrementRetry()" class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-300 shadow-sm transition-all active:scale-95 flex items-center justify-center">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT COLUMN: Question Bank (INTERACTIVE DESIGN) --}}
                    <div class="lg:col-span-8 flex flex-col h-full">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] flex flex-col h-full overflow-hidden relative">

                            {{-- Header & Toolbar (Sticky) --}}
                            <div class="p-6 border-b border-slate-100 bg-white z-20 sticky top-0 backdrop-blur-sm bg-white/90">

                                {{-- Top Row: Title & Total Soal --}}
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-5">
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-lg flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm shadow-sm">
                                                <i class="fas fa-layer-group"></i>
                                            </div>
                                            Pilih Bank Soal
                                        </h3>
                                        <p class="text-xs text-slate-500 mt-1 ml-10">Pilih materi yang akan diujikan.</p>
                                    </div>

                                    {{-- WIDGET TOTAL SOAL (Stat Box Style) --}}
                                    <div class="relative group">
                                        <div class="absolute inset-0 bg-indigo-50 rounded-xl transform transition-transform group-hover:scale-105"></div>
                                        <div class="relative flex items-center bg-white border border-indigo-100 rounded-xl p-1.5 pr-4 shadow-sm">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-xs mr-3 shadow-md">
                                                #
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-[10px] font-extrabold text-indigo-400 uppercase tracking-wider leading-none mb-0.5">Total Soal</span>
                                                <div class="flex items-center cursor-pointer">
                                                    <select name="question_count" class="appearance-none bg-transparent border-none p-0 text-sm font-black text-slate-800 focus:ring-0 cursor-pointer w-full text-center z-15">
                                                        <option value="" disabled selected>0</option>
                                                        @for ($i = 5; $i <= 50; $i += 5)
                                                            <option value="{{ $i }}">{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- SEARCH BAR --}}
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-slate-400 group-focus-within:text-indigo-500 transition-colors"></i>
                                    </div>
                                    <input type="text" id="search-bank" placeholder="Cari nama bank soal (misal: Fisika, Biologi)..."
                                           class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 bg-slate-50/30 text-sm font-medium text-slate-700 placeholder-slate-400
                                                  focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-sm">
                                </div>
                            </div>

                            {{-- Content Area --}}
                            <div class="flex-1 bg-slate-50/50 p-6 min-h-[400px] relative overflow-y-auto custom-scrollbar">
                                {{-- Background Pattern --}}
                                <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 20px 20px;"></div>

                                {{-- Empty State (No Category Selected) --}}
                                <div id="no-category-msg" class="h-full flex flex-col items-center justify-center text-center text-slate-400 relative z-10 animate-fade-in">
                                    <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-sm mb-4 border border-slate-100 rotate-3 transition-transform hover:rotate-6">
                                        <i class="fas fa-arrow-left text-3xl text-indigo-300 animate-pulse-horizontal"></i>
                                    </div>
                                    <h3 class="font-bold text-slate-700 text-base mb-1">Mulai dengan Memilih Mapel</h3>
                                    <p class="text-xs text-slate-500 max-w-[200px]">Pilih mata pelajaran di panel kiri untuk melihat bank soal.</p>
                                </div>

                                {{-- Bank List Container --}}
                                <div id="bank-scroll-area" class="hidden grid grid-cols-1 gap-3 relative z-10">
                                    @foreach($banks as $bank)
                                        <div class="bank-card group transition-all duration-300" data-category="{{ $bank->question_category_id }}">
                                            <label class="relative cursor-pointer block">
                                                <input type="checkbox" name="question_bank_ids[]" value="{{ $bank->id }}" class="hidden peer">

                                                {{-- Card UI --}}
                                                <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden transition-all duration-200
                                                            hover:shadow-md hover:border-indigo-300 hover:-translate-y-0.5
                                                            peer-checked:border-indigo-500 peer-checked:ring-1 peer-checked:ring-indigo-500 peer-checked:bg-indigo-50/40">

                                                    {{-- Active Indicator --}}
                                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-transparent peer-checked:bg-indigo-500 transition-colors rounded-l-xl"></div>

                                                    <div class="flex items-center gap-4 pl-2">
                                                        {{-- Icon --}}
                                                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-lg shrink-0
                                                                    group-hover:bg-white group-hover:text-indigo-500 group-hover:shadow-sm
                                                                    peer-checked:bg-indigo-100 peer-checked:text-indigo-600 transition-all duration-300">
                                                            <i class="fas fa-book-open"></i>
                                                        </div>

                                                        {{-- Info --}}
                                                        <div class="flex-1 min-w-0">
                                                            <div class="flex justify-between items-start">
                                                                <h4 class="font-bold text-slate-800 text-sm mb-1.5 truncate pr-2 group-hover:text-indigo-700 transition-colors bank-name">
                                                                    {{ $bank->name }}
                                                                </h4>

                                                                {{-- Checkbox Circle --}}
                                                                <div class="w-6 h-6 rounded-full border-2 border-slate-200 flex items-center justify-center shrink-0
                                                                            bg-white peer-checked:border-indigo-500 peer-checked:bg-indigo-500 transition-all shadow-sm">
                                                                    <i class="fas fa-check text-white text-[10px] opacity-0 peer-checked:opacity-100 transform scale-50 peer-checked:scale-100 transition-all"></i>
                                                                </div>
                                                            </div>

                                                            <div class="flex items-center gap-3 text-xs text-slate-500">
                                                                <span class="flex items-center gap-1.5 bg-slate-50 px-2 py-1 rounded-md text-[10px] font-bold text-slate-500 uppercase tracking-wide border border-slate-100 peer-checked:bg-white peer-checked:border-indigo-100 peer-checked:text-indigo-600">
                                                                    <i class="fas fa-list-ol"></i> {{ $bank->questions_count ?? 0 }} Soal
                                                                </span>
                                                                <span class="text-[10px] text-slate-400 flex items-center gap-1">
                                                                    <i class="far fa-calendar"></i> {{ \Carbon\Carbon::parse($bank->created_at)->format('d M Y') }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach

                                    {{-- State: No Search Results --}}
                                    <div id="no-search-results" class="hidden flex-col items-center justify-center py-12 text-center text-slate-400">
                                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-3">
                                            <i class="fas fa-search text-xl opacity-50"></i>
                                        </div>
                                        <p class="text-sm font-medium text-slate-600">Bank soal tidak ditemukan</p>
                                        <p class="text-xs">Coba kata kunci lain.</p>
                                    </div>

                                    {{-- State: Category Empty --}}
                                    <div id="empty-bank-msg" class="hidden flex-col items-center justify-center py-12 text-center text-slate-400">
                                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-3">
                                            <i class="far fa-folder-open text-xl opacity-50"></i>
                                        </div>
                                        <p class="text-sm font-medium text-slate-600">Tidak ada bank soal</p>
                                        <p class="text-xs">Belum ada data untuk mapel ini.</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Footer Options --}}
                            <div class="p-4 border-t border-slate-100 bg-white z-20">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-2 text-slate-400 text-[10px] font-bold uppercase tracking-wide">
                                        <i class="fas fa-sort"></i> Urutan
                                    </div>
                                    <div class="flex bg-slate-100 p-1 rounded-lg">
                                        <label class="cursor-pointer relative">
                                            <input type="radio" name="question_order" value="random" checked class="peer hidden">
                                            <span class="block px-3 py-1.5 rounded-md text-xs font-bold text-slate-500 transition-all z-10 relative
                                                         peer-checked:bg-white peer-checked:text-indigo-600 peer-checked:shadow-sm">
                                                <i class="fas fa-random mr-1"></i> Acak
                                            </span>
                                        </label>
                                        <label class="cursor-pointer relative">
                                            <input type="radio" name="question_order" value="ordered" class="peer hidden">
                                            <span class="block px-3 py-1.5 rounded-md text-xs font-bold text-slate-500 transition-all z-10 relative
                                                         peer-checked:bg-white peer-checked:text-indigo-600 peer-checked:shadow-sm">
                                                <i class="fas fa-list-ol mr-1"></i> Urut
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </main>
</div>

{{-- Styles --}}
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in-down { animation: fadeInDown 0.3s ease-out forwards; }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in-up { animation: fadeInUp 0.2s ease-out forwards; }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }

    @keyframes pulseHorizontal { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(-5px); } }
    .animate-pulse-horizontal { animation: pulseHorizontal 1.5s infinite ease-in-out; }

    /* HIDE DEFAULT DATE ICON */
    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        background: transparent;
        bottom: 0; color: transparent; cursor: pointer; height: auto;
        left: 0; position: absolute; right: 0; top: 0; width: auto; z-index: 10;
    }
    input[type="datetime-local"] { padding-right: 0 !important; }
</style>

@push('script')
<script>
    function incrementRetry() {
        const input = document.getElementById('retryInput');
        input.value = parseInt(input.value) + 1;
    }
    function decrementRetry() {
        const input = document.getElementById('retryInput');
        if(parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    }

    document.addEventListener('DOMContentLoaded', function() {

        // --- 1. VARIABLE DEFINITION ---
        const noCategoryMsg = document.getElementById('no-category-msg');
        const bankScrollArea = document.getElementById('bank-scroll-area');
        const bankCards = document.querySelectorAll('.bank-card');
        const emptyBankMsg = document.getElementById('empty-bank-msg');
        const searchInputBank = document.getElementById('search-bank');
        const noSearchResults = document.getElementById('no-search-results');

        let currentCategoryId = null;

        // --- 2. FILTER LOGIC (Category + Search) ---
        function filterBanks() {
            if(!bankScrollArea) return;

            // Jika belum pilih kategori
            if(!currentCategoryId) {
                noCategoryMsg.classList.remove('hidden');
                bankScrollArea.classList.add('hidden');
                return;
            }

            noCategoryMsg.classList.add('hidden');
            bankScrollArea.classList.remove('hidden');

            const searchTerm = searchInputBank ? searchInputBank.value.toLowerCase() : '';
            let visibleCount = 0;
            let totalInCategory = 0;

            bankCards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                const cardName = card.querySelector('.bank-name').textContent.toLowerCase();
                const checkbox = card.querySelector('input[type="checkbox"]');

                const isCategoryMatch = (cardCat === currentCategoryId);
                const isSearchMatch = cardName.includes(searchTerm);

                if(isCategoryMatch) {
                    totalInCategory++;
                    if(isSearchMatch) {
                        card.style.display = 'block';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                } else {
                    card.style.display = 'none';
                    if(checkbox) checkbox.checked = false;
                }
            });

            // Handling Empty States
            if (totalInCategory === 0) {
                emptyBankMsg.classList.remove('hidden'); emptyBankMsg.classList.add('flex');
                if(noSearchResults) { noSearchResults.classList.add('hidden'); noSearchResults.classList.remove('flex'); }
            } else if (visibleCount === 0 && totalInCategory > 0) {
                emptyBankMsg.classList.add('hidden'); emptyBankMsg.classList.remove('flex');
                if(noSearchResults) { noSearchResults.classList.remove('hidden'); noSearchResults.classList.add('flex'); }
            } else {
                emptyBankMsg.classList.add('hidden'); emptyBankMsg.classList.remove('flex');
                if(noSearchResults) { noSearchResults.classList.add('hidden'); noSearchResults.classList.remove('flex'); }
            }
        }

        // --- 3. SEARCH LISTENER ---
        if(searchInputBank) {
            searchInputBank.addEventListener('input', filterBanks);
        }

        // --- 4. DROPDOWN LOGIC ---
        const dropdowns = document.querySelectorAll('.custom-dropdown');
        dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('.dropdown-trigger');
            const menu = dropdown.querySelector('.dropdown-menu');
            const hiddenInput = dropdown.querySelector('input[type="hidden"]');
            const labelSpan = dropdown.querySelector('.select-label');
            const arrow = dropdown.querySelector('.arrow-icon');
            const searchInput = dropdown.querySelector('.dropdown-search');
            const items = dropdown.querySelectorAll('.dropdown-item');
            const noResults = dropdown.querySelector('.no-results');

            // Init Value
            if(hiddenInput.value) {
                const initialItem = Array.from(items).find(item => item.dataset.value === hiddenInput.value);
                if(initialItem) {
                    labelSpan.textContent = initialItem.dataset.label;
                    labelSpan.classList.remove('text-slate-500'); labelSpan.classList.add('text-slate-900');
                    const initialIcon = initialItem.querySelector('.check-icon');
                    if(initialIcon) initialIcon.classList.remove('opacity-0');
                    initialItem.classList.add('bg-indigo-50');

                    if(dropdown.id === 'dropdown-category') {
                        currentCategoryId = hiddenInput.value;
                        filterBanks();
                    }
                }
            }

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                document.querySelectorAll('.custom-dropdown').forEach(d => {
                    if(d !== dropdown) {
                        d.querySelector('.dropdown-menu').classList.add('hidden');
                        d.querySelector('.arrow-icon').classList.remove('rotate-180');
                    }
                });
                menu.classList.toggle('hidden');
                arrow.classList.toggle('rotate-180');
                if(!menu.classList.contains('hidden') && searchInput) setTimeout(() => searchInput.focus(), 100);
            });

            if(searchInput) {
                searchInput.addEventListener('input', (e) => {
                    const filter = e.target.value.toLowerCase();
                    let hasVisible = false;
                    items.forEach(item => {
                        const text = item.dataset.label.toLowerCase();
                        if(text.includes(filter)) {
                            item.style.display = 'flex'; hasVisible = true;
                        } else {
                            item.style.display = 'none';
                        }
                    });
                    if(noResults) noResults.classList.toggle('hidden', hasVisible);
                });
            }

            items.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const value = item.dataset.value;
                    const label = item.dataset.label;
                    hiddenInput.value = value;
                    labelSpan.textContent = label;
                    labelSpan.classList.remove('text-slate-500'); labelSpan.classList.add('text-slate-900');

                    items.forEach(i => {
                        const icon = i.querySelector('.check-icon');
                        if(icon) icon.classList.add('opacity-0');
                        i.classList.remove('bg-indigo-50');
                    });

                    const activeIcon = item.querySelector('.check-icon');
                    if(activeIcon) activeIcon.classList.remove('opacity-0');
                    item.classList.add('bg-indigo-50');

                    menu.classList.add('hidden');
                    arrow.classList.remove('rotate-180');

                    if(dropdown.id === 'dropdown-category') {
                        currentCategoryId = value;
                        if(searchInputBank) searchInputBank.value = ''; // Reset search on cat change
                        filterBanks();
                    }
                });
            });

            document.addEventListener('click', (e) => {
                if(!dropdown.contains(e.target)) {
                    menu.classList.add('hidden');
                    arrow.classList.remove('rotate-180');
                }
            });
        });
    });
</script>
@endpush
@endsection
