@extends('layouts.admin')

@section('content')
<div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]">
    <main class="w-full p-6 md:p-10 pb-20">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('quizzes.index') }}" class="hover:text-[#5454FF] font-medium transition-colors">Daftar Kuis</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="font-bold text-gray-800">Generator Kuis Otomatis</span>
        </div>

        {{-- PERBAIKAN: Alert Error yang Lebih Jelas --}}
        @if ($errors->any())
            <div class="max-w-4xl mx-auto mb-6 p-5 bg-rose-50 border border-rose-100 rounded-[24px] flex gap-4 items-start shadow-sm animate-bounce">
                <i class="fas fa-exclamation-circle text-rose-500 mt-1"></i>
                <div>
                    <h4 class="text-rose-800 font-black text-sm uppercase tracking-wider mb-1">Ada Kesalahan Input:</h4>
                    <ul class="list-disc list-inside text-rose-600 text-sm font-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-[40px] p-8 md:p-12 border border-gray-100 shadow-2xl shadow-gray-200/30 max-w-4xl mx-auto relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-indigo-50 rounded-bl-full -mr-16 -mt-16 opacity-50"></div>

            <div class="relative z-10 mb-10 border-b border-gray-50 pb-8 text-center md:text-left">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Setup Kuis Otomatis</h1>
                <p class="text-gray-500 mt-2 font-medium">Sistem akan menarik butir soal secara cerdas berdasarkan preferensi Anda.</p>
            </div>

            <form action="{{ route('quizzes.store') }}" method="POST" id="createQuizForm">
                @csrf

                {{-- BAGIAN 1: INFO DASAR --}}
                <div class="space-y-8 mb-12">
                    <h3 class="font-black text-gray-900 text-sm uppercase tracking-[3px] flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center shadow-lg"><i class="fas fa-info text-xs"></i></span>
                        Informasi Dasar
                    </h3>

                    <div class="grid grid-cols-1 gap-8">
                        {{-- Judul --}}
                        <div class="group">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Judul Kuis</label>
                            <input type="text" name="quiz_name" value="{{ old('quiz_name') }}" required placeholder="Contoh: Ujian Tengah Semester Matematika"
                                class="w-full px-8 py-5 rounded-[24px] border-2 border-transparent bg-[#F8F9FD] focus:bg-white focus:border-[#5454FF] transition-all outline-none font-bold text-gray-800 text-lg shadow-sm">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Kategori --}}
                            <div class="group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Label Kategori</label>
                                <div class="relative">
                                    <select name="quiz_category_id" required class="custom-select w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none cursor-pointer appearance-none">
                                        <option value="" disabled selected>Pilih Kategori...</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('quiz_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                                </div>
                            </div>

                            {{-- Retry --}}
                            <div class="group">
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Kesempatan (Max Retry)</label>
                                <input type="number" name="retry" value="{{ old('retry', 1) }}" min="1" required
                                    class="w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-black text-gray-800 text-lg outline-none text-center">
                            </div>
                        </div>

                        {{-- Waktu --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8 bg-[#F8F9FD] rounded-[32px] border border-gray-100">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Waktu Mulai (Start)</label>
                                <input type="datetime-local" name="start_limit" value="{{ old('start_limit') }}" required
                                    class="w-full px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none shadow-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Waktu Selesai (End)</label>
                                <input type="datetime-local" name="end_limit" value="{{ old('end_limit') }}" required
                                    class="w-full px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BAGIAN 2: SUMBER SOAL --}}
                <div class="bg-indigo-600 rounded-[32px] p-8 md:p-10 shadow-xl shadow-indigo-100 relative overflow-hidden">
                    <i class="fas fa-magic absolute top-10 right-10 text-white opacity-10 text-6xl rotate-12"></i>
                    <h3 class="font-black text-white text-sm uppercase tracking-[3px] flex items-center gap-3 mb-8 relative z-10">
                        <span class="w-8 h-8 rounded-xl bg-white/20 text-white flex items-center justify-center"><i class="fas fa-database text-xs"></i></span>
                        Sumber Soal (Generator)
                    </h3>
                    {{-- Tambahkan di dalam form --}}
<div class="group">
    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Pilih Bank Soal Utama</label>
    <div class="relative">
        <select name="question_bank_id" required class="custom-select w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none cursor-pointer appearance-none">
            <option value="" disabled selected>Pilih Bank Soal...</option>
            @foreach($banks as $bank)
                <option value="{{ $bank->id }}" {{ old('question_bank_id') == $bank->id ? 'selected' : '' }}>
                    {{ $bank->name }} (Tersedia: {{ $bank->questions_count }} Soal)
                </option>
            @endforeach
        </select>
        <i class="fas fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
    </div>
</div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                        {{-- Jumlah Soal --}}
                        <div>
                            <label class="block text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-3 text-center md:text-left">Target Jumlah Soal</label>
                            <div class="relative">
                                <select name="question_count" required class="custom-select w-full px-8 py-5 rounded-[24px] bg-white border-none focus:ring-4 focus:ring-white/20 font-black text-gray-900 text-xl outline-none cursor-pointer appearance-none text-center">
                                    <option value="" disabled {{ old('question_count') ? '' : 'selected' }}>Pilih Jumlah...</option>
                                    @for ($i = 5; $i <= 50; $i += 5)
                                        <option value="{{ $i }}" {{ old('question_count') == $i ? 'selected' : '' }}>{{ $i }} BUTIR</option>
                                    @endfor
                                </select>
                                <i class="fas fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-indigo-400 pointer-events-none"></i>
                            </div>
                        </div>

                        {{-- Metode --}}
                        <div>
                            <label class="block text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-3 text-center md:text-left">Metode Acak Soal</label>
                            <div class="flex gap-4">
                                <label class="flex-1 cursor-pointer group">
                                    <input type="radio" name="question_order" value="random" checked class="hidden peer">
                                    <div class="h-16 flex items-center justify-center bg-white/10 border-2 border-white/20 rounded-2xl text-white font-black text-sm peer-checked:bg-white peer-checked:text-indigo-600 transition-all group-hover:bg-white/20">
                                        ACAK
                                    </div>
                                </label>
                                <label class="flex-1 cursor-pointer group">
                                    <input type="radio" name="question_order" value="ordered" class="hidden peer">
                                    <div class="h-16 flex items-center justify-center bg-white/10 border-2 border-white/20 rounded-2xl text-white font-black text-sm peer-checked:bg-white peer-checked:text-indigo-600 transition-all group-hover:bg-white/20">
                                        URUT
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Form --}}
                <div class="mt-12 pt-10 border-t border-gray-50 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="flex-1 bg-[#5454FF] text-white px-10 py-5 rounded-[24px] font-black text-lg hover:bg-indigo-700 shadow-2xl shadow-indigo-100 hover:-translate-y-1 transition-all duration-300">
                        <i class="fas fa-bolt mr-2"></i> Publish Kuis Sekarang
                    </button>
                    <a href="{{ route('quizzes.index') }}" class="flex-1 bg-gray-100 text-gray-500 px-10 py-5 rounded-[24px] font-black text-lg text-center hover:bg-gray-200 transition-all flex items-center justify-center">
                        Batal
                    </a>
                </div>
                
            </form>
        </div>
    </main>
</div>

<style>
    .custom-select {
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: none !important;
    }
    .custom-select::-ms-expand { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    body, html { height: 100%; overflow-y: auto !important; }
</style>
@endsection