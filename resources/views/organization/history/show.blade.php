@extends('layouts.organization')

@section('styles')
<style>
    /* --- ANIMASI CUSTOM --- */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-enter {
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0; /* Mulai hidden */
    }

    /* Delay untuk efek berurutan */
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }

    /* Hover Card Effect */
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }

    /* --- PRINT STYLES (JANGAN UBAH BAGIAN INI) --- */
    @media print {
        @page { size: landscape; margin: 5mm; }

        /* Matikan semua animasi saat print */
        *, *::before, *::after {
            animation: none !important;
            transition: none !important;
            transform: none !important;
            opacity: 1 !important;
        }

        body, html, #app, main, .flex-1, .h-screen, .overflow-y-auto {
            height: auto !important; min-height: 0 !important; overflow: visible !important;
            width: 100% !important; margin: 0 !important; padding: 0 !important;
            background-color: white !important; position: static !important; display: block !important;
        }

        .no-print, .no-print *, nav, aside, .sidebar, header, footer, .fixed, .col-detail, .col-avatar {
            display: none !important;
        }

        .overflow-x-auto { overflow: visible !important; display: block !important; }
        table { width: 100% !important; border-collapse: collapse !important; table-layout: fixed !important; font-size: 10pt !important; }
        th, td { border: 1px solid #000 !important; padding: 4px !important; text-align: left !important; color: #000 !important; }

        .rounded-2xl, .shadow-sm, .border { border-radius: 0 !important; box-shadow: none !important; border: 1px solid #ccc !important; }
        .badge-status { background: transparent !important; border: none !important; color: black !important; font-weight: bold !important; padding: 0 !important; }
    }
</style>
@endsection

@section('content')
<div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative bg-[#F8F9FD]"
     x-data="{
        showModal: false,
        activeStudent: null,
        activeScore: 0,
        activeCorrect: 0,
        activeWrong: 0,
        activeDetails: []
     }">

    {{-- HEADER --}}
    <div class="w-full px-6 md:px-10 pt-8 pb-6 bg-white border-b border-gray-100 sticky top-0 z-30 shadow-sm/50 backdrop-blur-md bg-white/90 print:static print:border-none print:shadow-none animate-enter">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('organization.history') }}" class="no-print h-10 w-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all duration-300 group hover:scale-105 active:scale-95 shadow-sm">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight print:text-xl">Detail Analisis Kuis</h1>
                <p class="text-gray-500 text-sm font-medium print:text-black">Laporan lengkap untuk kuis: <span class="text-indigo-600 font-bold print:text-black">{{ $quiz->quiz_name }}</span></p>
                <p class="hidden print:block text-[10px] text-gray-500 mt-1">Dicetak pada: {{ date('d M Y, H:i') }}</p>
            </div>
        </div>

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 print:grid-cols-4 print:gap-2">
            {{-- Card 1 --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm flex items-center justify-between print:p-2 hover-lift animate-enter delay-100">
                <div>
                    <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest print:text-black">Total Peserta</p>
                    <h3 class="text-2xl font-black mt-1 text-gray-900 print:text-lg">{{ $stats['total_participants'] }}</h3>
                </div>
                <div class="h-10 w-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center no-print transform transition-transform group-hover:rotate-12">
                    <i class="fas fa-users"></i>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm flex items-center justify-between print:p-2 hover-lift animate-enter delay-200">
                <div>
                    <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest print:text-black">Rata-rata</p>
                    <h3 class="text-2xl font-black mt-1 text-gray-900 print:text-lg">{{ $stats['average_score'] }}</h3>
                </div>
                <div class="no-print h-10 w-10 rounded-full {{ $stats['average_score'] >= 70 ? 'bg-green-50 text-green-600' : 'bg-orange-50 text-orange-600' }} flex items-center justify-center font-bold">
                    {{ $stats['average_score'] >= 70 ? 'A' : 'C' }}
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm flex items-center justify-between print:p-2 hover-lift animate-enter delay-300">
                <div>
                    <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest print:text-black">Kelulusan</p>
                    <h3 class="text-2xl font-black mt-1 text-gray-900 print:text-lg">{{ $stats['pass_rate'] }}%</h3>
                </div>
                <div class="h-10 w-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center no-print">
                    <i class="fas fa-percentage"></i>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm flex flex-col justify-center print:p-2 hover-lift animate-enter delay-300">
               <div class="flex justify-between items-center mb-1">
                   <span class="text-[10px] uppercase font-bold text-gray-400 print:text-black">Tertinggi</span>
                   <span class="text-sm font-black text-green-600 print:text-black">{{ $stats['max_score'] }}</span>
               </div>
               <div class="w-full bg-gray-100 h-1.5 rounded-full mb-2 overflow-hidden no-print">
                   <div class="bg-green-500 h-1.5 rounded-full transition-all duration-1000 ease-out" style="width: 0%" x-init="setTimeout(() => $el.style.width = '{{ $stats['max_score'] }}%', 500)"></div>
               </div>
               <div class="flex justify-between items-center mb-1">
                   <span class="text-[10px] uppercase font-bold text-gray-400 print:text-black">Terendah</span>
                   <span class="text-sm font-black text-red-500 print:text-black">{{ $stats['min_score'] }}</span>
               </div>
               <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden no-print">
                   <div class="bg-red-400 h-1.5 rounded-full transition-all duration-1000 ease-out" style="width: 0%" x-init="setTimeout(() => $el.style.width = '{{ $stats['min_score'] }}%', 500)"></div>
               </div>
            </div>
        </div>
    </div>

    <main class="px-6 md:px-10 py-6 print:p-0">

        {{-- TOOLBAR --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6 no-print animate-enter delay-300">
            <form action="{{ url()->current() }}" method="GET" class="relative w-full md:w-96 group">
                @if(request('date')) <input type="hidden" name="date" value="{{ request('date') }}"> @endif

                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama siswa..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition-all shadow-sm group-hover:shadow-md">

                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400 group-hover:text-indigo-500 transition-colors"></i>
                </div>
            </form>

            <div class="flex gap-2">
                <a href="{{ route('organization.history.export', ['id' => $quiz->id, 'search' => request('search')]) }}"
                   class="bg-white border border-gray-200 text-green-700 hover:bg-green-50 hover:border-green-300 hover:shadow-md px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all active:scale-95 flex items-center gap-2">
                    <i class="fas fa-file-excel text-lg"></i> Export Excel
                </a>
                <button onclick="window.print()"
                        class="bg-indigo-600 text-white hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all active:scale-95 flex items-center gap-2">
                    <i class="fas fa-print text-lg"></i> Cetak PDF
                </button>
            </div>
        </div>

        {{-- TABEL DATA --}}
        <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden print:border-none print:shadow-none animate-enter delay-300">
            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-500 font-bold tracking-widest print:bg-gray-200 print:text-black">
                        <tr>
                            <th class="px-8 py-4 print:px-2">Siswa</th>
                            <th class="px-6 py-4 print:px-2">Mulai</th>
                            <th class="px-6 py-4 print:px-2">Selesai</th>
                            <th class="px-6 py-4 text-center print:px-2">Skor</th>
                            <th class="px-6 py-4 text-center col-detail no-print">Detail</th>
                            <th class="px-6 py-4 text-right pr-8 print:px-2 print:text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 print:divide-black">
                        @foreach($attempts as $index => $attempt)
                            @php
                                $detailsJson = $attempt->details->map(function($detail) {
                                    $kunci = $detail->question && $detail->question->answers
                                                ? $detail->question->answers->where('is_correct', 1)->first()
                                                : null;
                                    return [
                                        'question' => $detail->question->content ?? 'Soal dihapus',
                                        'user_answer' => $detail->answer->content ?? 'Tidak dijawab',
                                        'is_correct' => $detail->score > 0,
                                        'correct_answer' => $kunci ? $kunci->content : '-'
                                    ];
                                })->toJson();

                                // Kalkulasi delay animasi (Staggered Effect)
                                // Maksimal 10 baris pertama dianimasikan agar tidak lag jika data banyak
                                $delay = ($index < 10) ? ($index * 100) . 'ms' : '0ms';
                            @endphp
                            <tr class="hover:bg-indigo-50/40 transition duration-200 group print:hover:bg-transparent animate-enter" style="animation-delay: {{ $delay }}; animation-fill-mode: forwards;">
                                <td class="px-8 py-4 print:px-2">
                                    <div class="flex items-center gap-3">
                                        <div class="col-avatar h-9 w-9 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 text-gray-600 flex items-center justify-center font-bold text-xs border border-white shadow-sm group-hover:scale-110 group-hover:shadow-md transition-all duration-300 no-print">
                                            {{ substr($attempt->user->name ?? '?', 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition print:text-black">{{ $attempt->user->name ?? 'User Terhapus' }}</p>
                                            <p class="text-[10px] text-gray-400 font-mono print:text-black">{{ $attempt->user->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 print:px-2">
                                    <span class="text-xs font-bold text-gray-700 print:text-black">{{ $attempt->created_at->format('H:i') }}</span>
                                    <br class="no-print">
                                    <span class="text-[10px] text-gray-400 print:text-black"> {{ $attempt->created_at->format('d/m/Y') }}</span>
                                </td>
                                <td class="px-6 py-4 print:px-2">
                                    <span class="text-xs font-bold text-gray-700 print:text-black">{{ $attempt->updated_at->format('H:i') }}</span>
                                    <br class="no-print">
                                    <span class="text-[10px] text-gray-400 print:text-black"> {{ $attempt->updated_at->format('d/m/Y') }}</span>
                                </td>
                                <td class="px-6 py-4 text-center print:px-2">
                                    <span class="text-lg font-black {{ $attempt->final_score >= 70 ? 'text-green-600' : 'text-red-500' }} print:text-black">
                                        {{ $attempt->final_score }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center col-detail no-print">
                                    <button @click="showModal = true; activeStudent = '{{ $attempt->user->name }}'; activeScore = {{ $attempt->final_score }}; activeCorrect = {{ $attempt->total_correct }}; activeWrong = {{ $attempt->total_wrong }}; activeDetails = {{ $detailsJson }};"
                                        class="text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-600 hover:text-white px-3 py-1.5 rounded-lg transition-all duration-300 border border-indigo-200 flex items-center gap-1 mx-auto hover:shadow-md active:scale-95 transform">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-right pr-8 print:px-2 print:text-center">
                                    @if($attempt->final_score >= 70)
                                        <span class="badge-status inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-[10px] font-black uppercase tracking-wide group-hover:bg-green-200 transition-colors">
                                            <i class="fas fa-check text-[9px] print:hidden"></i> Lulus
                                        </span>
                                    @else
                                        <span class="badge-status inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-[10px] font-black uppercase tracking-wide group-hover:bg-red-200 transition-colors">
                                            <i class="fas fa-times text-[9px] print:hidden"></i> Gagal
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50 no-print">
                {{ $attempts->links() }}
            </div>
        </div>
        <div class="h-10"></div>
    </main>

    {{-- MODAL (Dengan Animasi Scale In) --}}
    <div x-show="showModal" style="display: none;" class="no-print fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="showModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-100">

                {{-- Header Modal --}}
                <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                    <div><h3 class="text-lg font-bold text-white">Detail Jawaban</h3><p class="text-indigo-200 text-xs mt-0.5">Siswa: <span x-text="activeStudent" class="font-bold text-white uppercase"></span></p></div>
                    <button @click="showModal = false" class="text-white hover:text-indigo-200 transition transform hover:rotate-90 duration-300"><i class="fas fa-times text-xl"></i></button>
                </div>

                {{-- Konten Modal (Tetap sama) --}}
                <div class="px-6 pt-6 pb-2 bg-[#F8F9FD]">
                    <div class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                        <div class="flex-1 flex items-center justify-center gap-2 text-green-600"><i class="fas fa-check-circle text-2xl animate-bounce"></i><div><p class="text-xs font-bold text-gray-400 uppercase">Benar</p><p class="text-xl font-black" x-text="activeCorrect"></p></div></div>
                        <div class="w-px h-10 bg-gray-100"></div>
                        <div class="flex-1 flex items-center justify-center gap-2 text-red-500"><i class="fas fa-times-circle text-2xl"></i><div><p class="text-xs font-bold text-gray-400 uppercase">Salah</p><p class="text-xl font-black" x-text="activeWrong"></p></div></div>
                        <div class="w-px h-10 bg-gray-100"></div>
                        <div class="flex-1 text-center"><p class="text-xs font-bold text-gray-400 uppercase">Skor</p><p class="text-xl font-black text-gray-900" x-text="activeScore"></p></div>
                    </div>
                </div>

                <div class="px-6 py-4 max-h-[60vh] overflow-y-auto custom-scrollbar bg-[#F8F9FD]">
                    <div class="space-y-4">
                        <template x-for="(detail, index) in activeDetails" :key="index">
                            <div class="bg-white p-5 rounded-xl border shadow-sm transition-all duration-300 hover:shadow-md" :class="detail.is_correct ? 'border-green-200 shadow-green-50' : 'border-red-200 shadow-red-50'">
                                <div class="flex justify-between items-start mb-3">
                                    <h4 class="font-bold text-gray-800 text-sm">Soal No. <span x-text="index + 1"></span></h4>
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide" :class="detail.is_correct ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" x-text="detail.is_correct ? 'BENAR' : 'SALAH'"></span>
                                </div>
                                <div class="mb-4 text-gray-600 text-sm font-medium" x-html="detail.question"></div>
                                <div class="flex flex-col gap-2">
                                    <div class="p-3 rounded-lg text-xs transition-colors" :class="detail.is_correct ? 'bg-green-50 border border-green-100' : 'bg-red-50 border border-red-100'"><p class="font-bold mb-1" :class="detail.is_correct ? 'text-green-700' : 'text-red-700'">Jawaban Siswa:</p><p x-html="detail.user_answer" class="text-gray-800"></p></div>
                                    <template x-if="!detail.is_correct"><div class="p-3 rounded-lg bg-gray-50 border border-gray-200 border-dashed text-xs"><p class="font-bold text-gray-500 mb-1">Kunci Jawaban:</p><p x-html="detail.correct_answer" class="text-gray-800"></p></div></template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-end"><button type="button" class="inline-flex justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition active:scale-95" @click="showModal = false">Tutup</button></div>
            </div>
        </div>
    </div>
</div>
@endsection
