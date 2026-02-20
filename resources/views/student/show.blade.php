@extends('layouts.student')

@section('content')
<div class="min-h-screen bg-[#F8F9FD] py-12 px-4">
    <div class="max-w-5xl mx-auto">

        <a href="{{ route('student.myquiz') }}" class="flex items-center text-gray-400 hover:text-gray-600 mb-8 font-bold transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> KEMBALI KE KUIS SAYA
        </a>

        {{-- INFO KUIS --}}
        <div class="bg-white rounded-[40px] p-8 md:p-10 shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row items-center gap-8">
            <div class="w-32 h-32 bg-indigo-600 rounded-[32px] flex items-center justify-center shadow-xl shadow-indigo-100 shrink-0">
                <i class="fas fa-graduation-cap text-5xl text-white"></i>
            </div>
            <div class="flex-1 text-center md:text-left">
                <span class="px-4 py-1.5 bg-indigo-50 text-[#5454FF] rounded-full text-[10px] font-black uppercase tracking-widest border border-indigo-100">
                    {{ $quiz->quizCategory->name ?? 'General Quiz' }}
                </span>
                <h1 class="text-3xl font-black text-gray-900 mt-3 mb-2">{{ $quiz->quiz_name }}</h1>
                <p class="text-gray-500 font-medium">Batas pengerjaan: {{ \Carbon\Carbon::parse($quiz->end_limit)->translatedFormat('d F Y, H:i') }}</p>
            </div>
        </div>

        {{-- KONDISI 1: JIKA SUDAH PERNAH DIKERJAKAN (Muncul Tabel Nilai) --}}
        @if($attempts->count() > 0)
            <div class="bg-white rounded-[32px] p-8 shadow-sm border border-gray-100 mb-8 animate-fade-in-up">
                <h2 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-3">
                    <i class="fas fa-history text-indigo-500"></i> Riwayat Pengerjaan Anda
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-gray-400 text-[10px] font-black uppercase tracking-widest px-4">
                                <th class="pb-2 pl-6">Percobaan</th>
                                <th class="pb-2">Waktu Selesai</th>
                                <th class="pb-2 text-center">Skor Akhir</th>
                                <th class="pb-2 text-right pr-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attempts as $index => $attempt)
                            <tr class="bg-[#F8F9FD] rounded-2xl overflow-hidden group hover:bg-indigo-50/50 transition-colors">
                                <td class="py-5 pl-6 rounded-l-2xl">
                                    <span class="w-8 h-8 bg-white rounded-lg flex items-center justify-center font-black text-xs shadow-sm">
                                        {{ $attempts->count() - $index }}
                                    </span>
                                </td>
                                <td class="py-5 font-bold text-gray-700 text-sm">
                                    {{ \Carbon\Carbon::parse($attempt->created_at)->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-5 text-center">
                                    <span class="text-xl font-black {{ $attempt->score >= 75 ? 'text-emerald-500' : 'text-rose-500' }}">
                                        {{ $attempt->score }}
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-400">/ 100</span>
                                </td>
                                <td class="py-5 text-right pr-6 rounded-r-2xl">
                                    <a href="#" class="text-[#5454FF] font-black text-xs hover:underline">LIHAT DETAIL</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
        {{-- KONDISI 2: BELUM PERNAH DIKERJAKAN (Hanya Overview) --}}
            <div class="bg-white rounded-[32px] p-8 shadow-sm border border-gray-100 mb-8">
                <h2 class="text-xl font-black text-gray-900 mb-4">Informasi Ujian</h2>
                <p class="text-gray-500 leading-relaxed mb-8">
                    Anda belum mengerjakan kuis ini. Silakan periksa detail di bawah ini sebelum memulai sesi ujian Anda.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-5 bg-[#F8F9FD] rounded-2xl border border-gray-50">
                        <p class="text-[10px] font-black text-gray-400 uppercase">Jumlah Soal</p>
                        <p class="text-xl font-black text-gray-800">{{ $quiz->question_count }} Soal</p>
                    </div>
                    <div class="p-5 bg-[#F8F9FD] rounded-2xl border border-gray-50">
                        <p class="text-[10px] font-black text-gray-400 uppercase">Durasi</p>
                        <p class="text-xl font-black text-gray-800">60 Menit</p>
                    </div>
                    <div class="p-5 bg-[#F8F9FD] rounded-2xl border border-gray-50">
                        <p class="text-[10px] font-black text-gray-400 uppercase">Batas Percobaan</p>
                        <p class="text-xl font-black text-gray-800">{{ $quiz->retry }} Kali</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- FOOTER AKSI --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6 bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm">
            <div class="flex items-start gap-4 max-w-md">
                <i class="fas fa-exclamation-circle text-rose-500 mt-1"></i>
                <p class="text-xs text-gray-500 leading-relaxed font-medium">
                    Pastikan koneksi internet stabil. Tombol di sebelah kanan akan memulai sesi ujian dan mengurangi jatah percobaan Anda.
                </p>
            </div>

            <form action="{{ route('student.quizzes.begin', $quiz->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full sm:w-auto px-10 py-5 bg-[#5454FF] text-white font-black rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                    <i class="fas {{ $attempts->count() > 0 ? 'fa-redo' : 'fa-play' }} text-xs"></i>
                    {{ $attempts->count() > 0 ? 'KERJAKAN ULANG' : 'MULAI SEKARANG' }}
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
