@extends('layouts.admin')

@section('content')
<div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]">
    <main class="w-full p-6 md:p-10 pb-20">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('quizzes.index') }}" class="hover:text-[#5454FF] font-medium transition-colors">Daftar Kuis</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="font-bold text-gray-800">Edit Pengaturan Kuis</span>
        </div>

        @if ($errors->any())
    <div style="background: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
        <p><strong>Waduh, ada yang salah:</strong></p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div class="bg-white rounded-[40px] p-8 md:p-12 border border-gray-100 shadow-2xl shadow-gray-200/30 max-w-4xl mx-auto relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-amber-50 rounded-bl-full -mr-16 -mt-16 opacity-50"></div>

            <div class="relative z-10 mb-10 border-b border-gray-50 pb-8">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Edit Kuis</h1>
                <p class="text-gray-500 mt-2 font-medium">Perbarui jadwal, token, atau jumlah soal untuk kuis ini.</p>
            </div>

            {{-- PERBAIKAN 2: Pastikan Route & Method Benar --}}
            <form action="{{ route('quizzes.update', $quiz->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-8 mb-12">
                    {{-- Judul --}}
                    <div class="group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Judul Kuis</label>
                        <input type="text" name="quiz_name" value="{{ old('quiz_name', $quiz->quiz_name) }}" required
                            class="w-full px-8 py-5 rounded-[24px] border-2 border-transparent bg-[#F8F9FD] focus:bg-white focus:border-[#5454FF] transition-all outline-none font-bold text-gray-800 text-lg shadow-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Kategori --}}
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Kategori</label>
                            <div class="relative">
                                <select name="quiz_category_id" required class="custom-select w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none cursor-pointer appearance-none">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('quiz_category_id', $quiz->quiz_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>

                        {{-- Token --}}
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Token Akses</label>
                            <input type="text" name="token" value="{{ old('token', $quiz->token) }}" required
                                class="w-full px-8 py-5 rounded-[24px] border-none bg-[#F8F9FD] focus:ring-2 focus:ring-[#5454FF] font-black text-[#5454FF] text-xl tracking-[4px] outline-none text-center uppercase">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Question Count --}}
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Jumlah Soal</label>
                            <select name="question_count" class="custom-select w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-black text-gray-800 text-lg outline-none cursor-pointer appearance-none text-center">
                                @for ($i = 5; $i <= 50; $i += 5)
                                    <option value="{{ $i }}" {{ old('question_count', $quiz->question_count) == $i ? 'selected' : '' }}>{{ $i }} BUTIR</option>
                                @endfor
                            </select>
                        </div>

                        {{-- Retry --}}
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Max Retry</label>
                            <input type="number" name="retry" value="{{ old('retry', $quiz->retry) }}" required
                                class="w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-black text-gray-800 text-lg outline-none text-center">
                        </div>
                    </div>

                    {{-- Waktu --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8 bg-[#F8F9FD] rounded-[32px] border border-gray-100">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Mulai</label>
                            {{-- PERBAIKAN 3: Format Waktu menggunakan Carbon yang lebih aman --}}
                            <input type="datetime-local" name="start_limit" 
                                value="{{ old('start_limit', $quiz->start_limit ? \Carbon\Carbon::parse($quiz->start_limit)->format('Y-m-d\TH:i') : '') }}" required
                                class="w-full px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none shadow-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Selesai</label>
                            <input type="datetime-local" name="end_limit" 
                                value="{{ old('end_limit', $quiz->end_limit ? \Carbon\Carbon::parse($quiz->end_limit)->format('Y-m-d\TH:i') : '') }}" required
                                class="w-full px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none shadow-sm">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 border-t border-gray-50 pt-10">
                    <button type="submit" class="flex-1 bg-[#5454FF] text-white px-10 py-5 rounded-[24px] font-black text-lg hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition-all">
                        Simpan Perubahan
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
    }
</style>
@endsection