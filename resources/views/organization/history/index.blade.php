@extends('layouts.organization')

@section('content')
{{-- 1. Tambahkan CSS untuk Animasi Masuk --}}
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeInUp 0.5s ease-out forwards;
    }
</style>

<div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative bg-[#F8F9FD]"
     {{-- 2. Tambahkan 'isLoading: false' ke x-data --}}
     x-data="{
        showModal: false,
        isLoading: false,
        activeStudent: null,
        activeScore: 0,
        activeCorrect: 0,
        activeWrong: 0,
        activeDetails: []
     }">

    {{-- 3. LOADING OVERLAY (Akan muncul saat dropdown diganti) --}}
    <div x-show="isLoading"
         x-transition.opacity.duration.300ms
         class="fixed inset-0 z-[60] bg-white/80 backdrop-blur-sm flex items-center justify-center"
         style="display: none;">
        <div class="flex flex-col items-center">
            <svg class="animate-spin h-10 w-10 text-indigo-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-sm font-bold text-indigo-600 animate-pulse">Memuat Data...</span>
        </div>
    </div>

    {{-- HEADER & STATS --}}
    <div class="w-full px-6 md:px-10 pt-8 pb-6 bg-white border-b border-gray-100 sticky top-0 z-30 shadow-sm/50 backdrop-blur-md bg-white/90">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-2">
                    <i class="fas fa-chart-pie text-indigo-600"></i> Riwayat Hasil
                </h1>
                <p class="text-gray-500 text-sm mt-1 font-medium">Analisis performa siswa dan hasil pengerjaan kuis.</p>
            </div>

            {{-- Filter Tools --}}
            <div class="flex items-center gap-3">
                <form action="{{ route('organization.history') }}" method="GET" class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-filter text-indigo-400 group-hover:text-indigo-600 transition"></i>
                    </div>

                    {{-- 4. Modifikasi Select: Ganti onchange biasa dengan Alpine event --}}
                    <select name="quiz_id"
                            @change="isLoading = true; $el.form.submit()"
                            class="pl-10 pr-10 py-2.5 bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block w-full md:w-64 transition-all hover:bg-white hover:shadow-sm cursor-pointer appearance-none font-bold">
                        <option value="">Semua Kuis</option>
                        @foreach($myQuizzes as $id => $name)
                            <option value="{{ $id }}" {{ $filterQuizId == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                    </div>
                </form>
            </div>
        </div>

        {{-- QUICK STATS CARDS --}}
        @php
            $totalAttempts = 0;
            $totalScoreSum = 0;
            $passedCount = 0;

            foreach($groupedHistory as $attempts) {
                $totalAttempts += $attempts->count();
                $totalScoreSum += $attempts->sum('final_score');
                $passedCount += $attempts->where('final_score', '>=', 70)->count();
            }
            $avgScore = $totalAttempts > 0 ? round($totalScoreSum / $totalAttempts, 1) : 0;
        @endphp

        {{-- 5. Tambahkan class 'animate-fade-in' agar stats muncul perlahan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-fade-in">

            {{-- CARD 1: TOTAL PENGERJAAN --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow duration-300">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Total Pengerjaan</p>
                    <h3 class="text-3xl font-black mt-1 text-gray-900">
                        {{ $totalAttempts }}
                        <span class="text-xs font-bold text-gray-400 ml-1 align-middle">Kali</span>
                    </h3>
                </div>
                <div class="h-12 w-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>

            {{-- CARD 2: RATA-RATA NILAI --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow duration-300">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Rata-rata Nilai</p>
                    <h3 class="text-3xl font-black mt-1 text-gray-900">{{ $avgScore }}</h3>
                </div>
                <div class="h-12 w-12 rounded-full {{ $avgScore >= 70 ? 'bg-green-50 text-green-600' : 'bg-orange-50 text-orange-600' }} flex items-center justify-center text-xl font-bold">
                    {{ $avgScore >= 70 ? 'A' : 'C' }}
                </div>
            </div>

            {{-- CARD 3: TINGKAT KELULUSAN --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow duration-300">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Tingkat Kelulusan</p>
                    <h3 class="text-3xl font-black mt-1 text-gray-900">
                        {{ $totalAttempts > 0 ? round(($passedCount / $totalAttempts) * 100) : 0 }}%
                    </h3>
                </div>
                <div class="h-12 w-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>

        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <main class="px-6 md:px-10 py-8 space-y-6">

        @if($groupedHistory->isEmpty())
            <div class="flex flex-col items-center justify-center py-24 text-center bg-white rounded-[30px] border border-gray-100 border-dashed animate-fade-in">
                <div class="h-24 w-24 bg-indigo-50 rounded-full flex items-center justify-center mb-6 animate-pulse">
                    <i class="fas fa-clipboard-list text-indigo-300 text-4xl"></i>
                </div>
                <h3 class="text-xl font-black text-gray-900">Belum Ada Riwayat</h3>
                <p class="text-gray-500 max-w-sm mt-2">Belum ada siswa yang menyelesaikan kuis.</p>
            </div>
        @else

            @foreach($groupedHistory as $quizName => $attempts)
                @php
                    $quizAvg = round($attempts->avg('final_score'), 1);
                    $quizId = $attempts->first()->quiz_id;
                    $topThree = $attempts->sortByDesc('final_score')->take(3);
                @endphp

                {{-- 6. Tambahkan style animation delay agar muncul berurutan (Cascade Effect) --}}
                <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden transition-all hover:shadow-md animate-fade-in"
                     style="animation-delay: {{ $loop->iteration * 100 }}ms"
                     x-data="{ open: false }">

                    {{-- Accordion Header --}}
                    <div @click="open = !open" class="px-6 py-5 cursor-pointer bg-white hover:bg-gray-50 transition-colors border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200">
                                <i class="fas fa-book-open text-lg"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-gray-900">{{ $quizName }}</h3>
                                <p class="text-xs text-gray-500 font-medium">
                                    <i class="far fa-clock mr-1"></i> Update Terakhir: {{ $attempts->first()->created_at->locale('id')->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-6">
                            <div class="text-right hidden md:block">
                                <p class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Rata-rata</p>
                                <p class="font-black text-lg {{ $quizAvg >= 70 ? 'text-green-600' : 'text-orange-500' }}">{{ $quizAvg }}</p>
                            </div>
                            <div class="text-right hidden md:block">
                                <p class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Peserta</p>
                                <p class="font-black text-lg text-gray-900">{{ $attempts->count() }}</p>
                            </div>
                            <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center transition-transform duration-300" :class="{'rotate-180': open}">
                                <i class="fas fa-chevron-down text-gray-500 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Accordion Body --}}
                    <div x-show="open" x-collapse class="border-t border-gray-50">
                        <div class="overflow-x-auto">
                            <div class="px-6 py-2 bg-yellow-50 border-b border-yellow-100 text-yellow-700 text-xs font-bold flex items-center gap-2">
                                <i class="fas fa-trophy"></i> Menampilkan 3 Nilai Tertinggi
                            </div>

                            <table class="w-full text-left border-collapse">
                                <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-extrabold tracking-widest">
                                    <tr>
                                        <th class="px-8 py-4">Siswa</th>
                                        <th class="px-6 py-4">Waktu Mulai</th>
                                        <th class="px-6 py-4">Waktu Selesai</th>
                                        <th class="px-6 py-4 text-center">Skor Akhir</th>
                                        <th class="px-6 py-4 text-center">Detail</th>
                                        <th class="px-6 py-4 text-right pr-8">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($topThree as $attempt)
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
                                        @endphp

                                        <tr class="hover:bg-indigo-50/30 transition duration-200 group">
                                            <td class="px-8 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="h-9 w-9 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 text-gray-600 flex items-center justify-center font-bold text-xs border border-white shadow-sm">
                                                        {{ substr($attempt->user->name ?? '?', 0, 2) }}
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition">{{ $attempt->user->name ?? 'User Terhapus' }}</p>
                                                        <p class="text-[10px] text-gray-400 font-mono">{{ $attempt->user->email ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-xs font-bold text-gray-700">{{ $attempt->created_at->format('H:i') }} WIB</span><br>
                                                <span class="text-[10px] text-gray-400">{{ $attempt->created_at->format('d M Y') }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-xs font-bold text-gray-700">{{ $attempt->updated_at->format('H:i') }} WIB</span><br>
                                                <span class="text-[10px] text-gray-400">{{ $attempt->updated_at->format('d M Y') }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="text-lg font-black {{ $attempt->final_score >= 70 ? 'text-green-600' : 'text-red-500' }}">
                                                    {{ $attempt->final_score }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <button @click="showModal = true; activeStudent = '{{ $attempt->user->name }}'; activeScore = {{ $attempt->final_score }}; activeCorrect = {{ $attempt->total_correct }}; activeWrong = {{ $attempt->total_wrong }}; activeDetails = {{ $detailsJson }};"
                                                    class="text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition border border-indigo-200 flex items-center gap-1 mx-auto">
                                                    <i class="fas fa-eye"></i> Detail
                                                </button>
                                            </td>
                                            <td class="px-6 py-4 text-right pr-8">
                                                @if($attempt->final_score >= 70)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-[10px] font-black uppercase tracking-wide">
                                                        <i class="fas fa-star text-[9px]"></i> Lulus
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-[10px] font-black uppercase tracking-wide">
                                                        <i class="fas fa-exclamation-circle text-[9px]"></i> Remedial
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex justify-end">
                             <a href="{{ route('organization.history.show', $quizId) }}" class="text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-2">
                                Lihat Analisis Semua Siswa <i class="fas fa-arrow-right"></i>
                             </a>
                        </div>
                    </div>
                </div>
            @endforeach

        @endif

        {{-- PAGINATION LINKS --}}
        <div class="mt-8 px-4 animate-fade-in" style="animation-delay: 500ms">
            {{ $historyData->appends(request()->query())->links() }}
        </div>
        <div class="h-10"></div>
    </main>

    {{-- MODAL DETAIL PER SISWA --}}
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-gray-100">

                {{-- Modal Header --}}
                <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-white">Detail Jawaban</h3>
                        <p class="text-indigo-200 text-xs mt-0.5">Siswa: <span x-text="activeStudent" class="font-bold text-white uppercase"></span></p>
                    </div>
                    <button @click="showModal = false" class="text-white hover:text-indigo-200 transition"><i class="fas fa-times text-xl"></i></button>
                </div>

                {{-- Modal Stats --}}
                <div class="px-6 pt-6 pb-2 bg-[#F8F9FD]">
                    <div class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                        <div class="flex-1 flex items-center justify-center gap-2 text-green-600">
                            <i class="fas fa-check-circle text-2xl"></i>
                            <div><p class="text-xs font-bold text-gray-400 uppercase">Benar</p><p class="text-xl font-black" x-text="activeCorrect"></p></div>
                        </div>
                        <div class="w-px h-10 bg-gray-100"></div>
                        <div class="flex-1 flex items-center justify-center gap-2 text-red-500">
                            <i class="fas fa-times-circle text-2xl"></i>
                            <div><p class="text-xs font-bold text-gray-400 uppercase">Salah</p><p class="text-xl font-black" x-text="activeWrong"></p></div>
                        </div>
                        <div class="w-px h-10 bg-gray-100"></div>
                        <div class="flex-1 text-center">
                            <p class="text-xs font-bold text-gray-400 uppercase">Skor</p>
                            <p class="text-xl font-black text-gray-900" x-text="activeScore"></p>
                        </div>
                    </div>
                </div>

                {{-- Modal Question List --}}
                <div class="px-6 py-4 max-h-[60vh] overflow-y-auto custom-scrollbar bg-[#F8F9FD]">
                    <div class="space-y-4">
                        <template x-for="(detail, index) in activeDetails" :key="index">
                            <div class="bg-white p-5 rounded-xl border shadow-sm" :class="detail.is_correct ? 'border-green-200 shadow-green-50' : 'border-red-200 shadow-red-50'">
                                <div class="flex justify-between items-start mb-3">
                                    <h4 class="font-bold text-gray-800 text-sm">Soal No. <span x-text="index + 1"></span></h4>
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide" :class="detail.is_correct ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" x-text="detail.is_correct ? 'BENAR' : 'SALAH'"></span>
                                </div>
                                <div class="mb-4 text-gray-600 text-sm font-medium" x-html="detail.question"></div>
                                <div class="flex flex-col gap-2">
                                    <div class="p-3 rounded-lg text-xs" :class="detail.is_correct ? 'bg-green-50 border border-green-100' : 'bg-red-50 border border-red-100'">
                                        <p class="font-bold mb-1" :class="detail.is_correct ? 'text-green-700' : 'text-red-700'">Jawaban Siswa:</p>
                                        <p x-html="detail.user_answer" class="text-gray-800"></p>
                                    </div>
                                    <template x-if="!detail.is_correct">
                                        <div class="p-3 rounded-lg bg-gray-50 border border-gray-200 border-dashed text-xs">
                                            <p class="font-bold text-gray-500 mb-1">Kunci Jawaban:</p>
                                            <p x-html="detail.correct_answer" class="text-gray-800"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex justify-end">
                    <button type="button" class="inline-flex justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition" @click="showModal = false">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
