@extends('layouts.organization')

@section('content')
<div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]">
    <main class="w-full p-6 md:p-10 pb-20">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('quizzes.index') }}" class="hover:text-[#5454FF] font-medium transition-colors">Daftar Kuis</a>
            <i class="fas fa-chevron-right text-[10px]"></i>
            <span class="font-bold text-gray-800">Edit Pengaturan Kuis</span>
        </div>

        {{-- Error Alerts (Server Side) - Tetap ditampilkan agar user tau list errornya --}}
        @if ($errors->any())
            <div class="max-w-4xl mx-auto mb-6 p-5 bg-rose-50 border border-rose-100 rounded-[24px] flex gap-4 items-start shadow-sm">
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
            {{-- Decorative Background --}}
            <div class="absolute top-0 right-0 w-40 h-40 bg-amber-50 rounded-bl-full -mr-16 -mt-16 opacity-50"></div>

            <div class="relative z-10 mb-10 border-b border-gray-50 pb-8">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Edit Kuis</h1>
                <p class="text-gray-500 mt-2 font-medium">Anda hanya dapat memperbarui judul, batas percobaan, dan jadwal kuis.</p>
            </div>

            <form action="{{ route('quizzes.update', $quiz->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- LOGIC PREPARATION --}}
                @php
                    // 1. Cari Retry
                    $dbRetry = $quiz->retry ?? $quiz->max_attempts ?? 1;

                    // 2. Cari Start Time
                    $rawStart = $quiz->start_limit ?? $quiz->start_time ?? null;
                    $valStart = $rawStart ? \Carbon\Carbon::parse($rawStart)->format('Y-m-d\TH:i') : '';

                    // 3. Cari End Time
                    $rawEnd = $quiz->end_limit ?? $quiz->end_time ?? null;
                    $valEnd = $rawEnd ? \Carbon\Carbon::parse($rawEnd)->format('Y-m-d\TH:i') : '';
                @endphp

                <input type="hidden" name="quiz_type_id" value="{{ $quiz->quiz_type_id ?? 1 }}">

                <div class="space-y-8 mb-12">
                    {{-- Bagian 1: Informasi yang Bisa Diubah --}}
                    <div class="space-y-8">
                        <h3 class="font-black text-gray-900 text-sm uppercase tracking-[3px] flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-lg"><i class="fas fa-pen-nib text-xs"></i></span>
                            Informasi Umum
                        </h3>

                        {{-- Judul Kuis --}}
                        <div class="group">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Judul Kuis</label>
                            <input type="text" name="quiz_name" 
                                value="{{ old('quiz_name', $quiz->quiz_name ?? $quiz->title) }}" required
                                class="w-full px-8 py-5 rounded-[24px] border-2 border-transparent bg-[#F8F9FD] focus:bg-white focus:border-[#5454FF] transition-all outline-none font-bold text-gray-800 text-lg shadow-sm">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Retry --}}
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Kesempatan Mengerjakan (Retry)</label>
                                
                                {{-- INPUT RETRY --}}
                                <input type="number" id="input_retry" name="retry" 
                                    value="{{ old('retry', $dbRetry) }}" 
                                    min="{{ $dbRetry }}" 
                                    required
                                    class="w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-black text-gray-800 text-lg outline-none text-center shadow-sm">
                                
                                <p class="text-[10px] text-gray-400 mt-2 ml-2 italic">
                                    *Minimal: {{ $dbRetry }} kali (Tidak bisa dikurangi)
                                </p>
                            </div>

                            {{-- Kategori (Terkunci) --}}
                            <div class="opacity-60 cursor-not-allowed">
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Kategori (Saat Ini)</label>
                                <div class="relative">
                                    <input type="text" value="{{ $quiz->category->name ?? '-' }}" disabled
                                        class="w-full px-8 py-5 rounded-[24px] bg-gray-100 border-none font-bold text-gray-500 outline-none cursor-not-allowed shadow-inner">
                                    <i class="fas fa-lock absolute right-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- QUIZ CATEGORY SELECT --}}
                    <div class="group">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Ubah Kategori Kuis</label>
                        <div class="relative">
                            <select name="quiz_category_id" id="category-select" required class="custom-select w-full px-8 py-5 rounded-[24px] bg-[#F8F9FD] border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none cursor-pointer appearance-none">
                                <option value="" disabled>Pilih Kategori...</option>
                                @foreach($quizCategories ?? [] as $qCat)
                                    <option value="{{ $qCat->id }}" 
                                        {{ (old('quiz_category_id', $quiz->category_id) == $qCat->id) ? 'selected' : '' }}>
                                        {{ $qCat->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-8 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 2: Pengaturan Waktu --}}
                    <div class="space-y-6">
                        <h3 class="font-black text-gray-900 text-sm uppercase tracking-[3px] flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-lg"><i class="fas fa-calendar-alt text-xs"></i></span>
                            Jadwal Kuis
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8 bg-[#F8F9FD] rounded-[32px] border border-gray-100">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Waktu Mulai</label>
                                <input type="datetime-local" name="start_limit"
                                    value="{{ old('start_limit', $valStart) }}" required
                                    class="w-full px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none shadow-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Waktu Selesai</label>
                                <input type="datetime-local" name="end_limit"
                                    value="{{ old('end_limit', $valEnd) }}" required
                                    class="w-full px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#5454FF] font-bold text-gray-700 outline-none shadow-sm">
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 3: Konfigurasi Soal & Token (Terkunci) --}}
                    <div class="bg-gray-50 rounded-[32px] p-8 border border-gray-100 opacity-70 relative overflow-hidden">
                        <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 italic">Jumlah Soal (Terkunci)</label>
                                <div class="h-16 flex items-center justify-center bg-white border border-gray-200 rounded-2xl font-black text-gray-400">
                                    {{ $quiz->total_soal ?? $quiz->question_count ?? 0 }} BUTIR
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 italic">Token Akses (Terkunci)</label>
                                <div class="h-16 flex items-center justify-center bg-white border border-gray-200 rounded-2xl font-black text-gray-400 tracking-[4px]">
                                    {{ $quiz->token ?? 'AUTO' }}
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-gray-400">
                            <i class="fas fa-info-circle text-xs"></i>
                            <p class="text-[10px] font-bold uppercase italic">Pengaturan ini tidak dapat diubah setelah kuis digenerate.</p>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 border-t border-gray-50 pt-10">
                    <button type="submit" class="flex-1 bg-[#5454FF] text-white px-10 py-5 rounded-[24px] font-black text-lg hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition-all active:scale-95">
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
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: none !important; 
    }
    .custom-select::-ms-expand {
        display: none;
    }
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    input:disabled { background-color: #f3f4f6 !important; }
</style>


{{-- SCRIPT VALIDASI RETRY --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const retryInput = document.getElementById('input_retry');
        const minVal = parseInt(retryInput.getAttribute('min'));

        retryInput.addEventListener('change', function() {
            let currentVal = parseInt(this.value);

            // Jika nilai kurang dari minimal
            if (isNaN(currentVal) || currentVal < minVal) {
                // Tampilkan SweetAlert
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Diizinkan!',
                    text: 'Jumlah kesempatan tidak boleh lebih kecil dari pengaturan sebelumnya (' + minVal + ' kali).',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#5454FF', // Sesuaikan warna tema
                    background: '#fff',
                    borderRadius: '24px'
                });

                // Reset nilai ke minimum
                this.value = minVal; 
            }
        });

        // Mencegah input minus saat mengetik
        retryInput.addEventListener('input', function() {
            if (this.value.includes('-')) {
                this.value = this.value.replace('-', '');
            }
        });
    });
</script>
@endsection