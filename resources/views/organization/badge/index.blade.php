@extends('layouts.organization')

@section('content')

    {{-- Inisialisasi Alpine.js untuk Modal --}}
    <div x-data="{ showLeaderboardModal: false }" class="relative">

        {{-- 1. MOBILE OVERLAY --}}
        <div id="mobileOverlay" class="fixed inset-0 bg-gray-900/60 z-40 hidden md:hidden transition-opacity opacity-0 backdrop-blur-sm"></div>

        {{-- 2. LAYOUT CONTAINER --}}
        <div class="flex h-screen overflow-hidden bg-[#F3F4F6]">



            {{-- 4. KONTEN WRAPPER --}}
            <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">

                {{-- Header Mobile --}}
                <header class="md:hidden bg-white/80 backdrop-blur-md border-b border-gray-200 p-4 flex items-center justify-between sticky top-0 z-30">
                    <div class="flex items-center gap-3">
                        <button id="mobileMenuBtn" class="text-gray-600 hover:text-[#5454FF] transition-colors focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <span class="font-extrabold text-gray-800 text-lg">Gamifikasi</span>
                    </div>
                </header>

                {{-- AREA UTAMA --}}
                <main class="p-6 lg:p-8 max-w-[1600px] mx-auto w-full">

                    {{-- Layout 2 Kolom (Badge & Leaderboard Widget) --}}
                    <div class="flex flex-col xl:flex-row gap-8">

                        {{-- KOLOM KIRI: DAFTAR BADGE --}}
                        <div class="flex-1">
                            <div class="mb-8">
                                <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">
                                    Daftar Level & Badge <span class="text-3xl align-top">🎖️</span>
                                </h1>
                                <p class="text-gray-500 font-medium text-sm leading-relaxed max-w-2xl">
                                    Sistem akan <span class="text-indigo-500 font-bold">otomatis menaikkan level siswa</span> saat poin mereka mencukupi.
                                </p>
                            </div>

                            {{-- Grid Badge --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($badges as $badge)
                                    @php
                                        $theme = match($badge->category) {
                                            'Yellow' => ['bg' => 'bg-gradient-to-br from-amber-50 to-white', 'border' => 'border-amber-100', 'icon_bg' => 'bg-gradient-to-br from-amber-400 to-orange-500', 'text' => 'text-amber-600'],
                                            'Blue' => ['bg' => 'bg-gradient-to-br from-blue-50 to-white', 'border' => 'border-blue-100', 'icon_bg' => 'bg-gradient-to-br from-blue-400 to-indigo-600', 'text' => 'text-blue-600'],
                                            'Green' => ['bg' => 'bg-gradient-to-br from-emerald-50 to-white', 'border' => 'border-emerald-100', 'icon_bg' => 'bg-gradient-to-br from-emerald-400 to-teal-500', 'text' => 'text-emerald-600'],
                                            'Teal' => ['bg' => 'bg-gradient-to-br from-cyan-50 to-white', 'border' => 'border-cyan-100', 'icon_bg' => 'bg-gradient-to-br from-cyan-400 to-blue-500', 'text' => 'text-cyan-600'],
                                            'Red' => ['bg' => 'bg-gradient-to-br from-rose-50 to-white', 'border' => 'border-rose-100', 'icon_bg' => 'bg-gradient-to-br from-rose-400 to-red-600', 'text' => 'text-rose-600'],
                                            'Pink' => ['bg' => 'bg-gradient-to-br from-fuchsia-50 to-white', 'border' => 'border-pink-100', 'icon_bg' => 'bg-gradient-to-br from-fuchsia-400 to-pink-600', 'text' => 'text-pink-600'],
                                            default => ['bg' => 'bg-gradient-to-br from-gray-50 to-white', 'border' => 'border-gray-200', 'icon_bg' => 'bg-gradient-to-br from-gray-400 to-gray-600', 'text' => 'text-gray-600']
                                        };
                                    @endphp
                                    <div class="relative {{ $theme['bg'] }} rounded-[28px] p-6 border {{ $theme['border'] }} shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col h-full">
                                        <div class="flex items-start justify-between mb-5">
                                            <div class="w-14 h-14 rounded-2xl {{ $theme['icon_bg'] }} flex items-center justify-center text-white text-2xl shadow-md border-2 border-white transform group-hover:scale-110 transition-transform">
                                                <i class="{{ $badge->image }}"></i>
                                            </div>
                                            <div class="px-3 py-1.5 rounded-full bg-white border border-gray-100 shadow-sm flex items-center gap-1.5">
                                                <i class="fas fa-flag-checkered text-[10px] {{ $theme['text'] }}"></i>
                                                <span class="text-xs font-black {{ $theme['text'] }}">{{ $badge->max_point }} XP</span>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-lg font-black text-gray-900 mb-2 leading-tight">{{ $badge->badge_name }}</h3>
                                            <p class="text-xs font-medium text-gray-500 leading-relaxed line-clamp-2">{{ $badge->description }}</p>
                                        </div>
                                        <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                                            <div class="flex flex-col">
                                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Syarat Minimal</span>
                                                <div class="flex items-center gap-1.5">
                                                    <i class="fas fa-bolt text-xs text-yellow-500"></i>
                                                    <span class="text-base font-black text-gray-800">{{ $badge->min_point }} <span class="text-[10px] text-gray-400 font-bold">XP</span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- KOLOM KANAN: WIDGET LEADERBOARD (Top 5) --}}
                        <div class="w-full xl:w-[380px] flex-shrink-0">
                            <div class="bg-white rounded-[28px] border border-gray-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.05)] sticky top-6 overflow-hidden">

                                {{-- Header Widget --}}
                                <div class="bg-gradient-to-br from-[#5454FF] to-[#3B3BFF] p-6 relative overflow-hidden">
                                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
                                    <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-20 h-20 bg-white opacity-10 rounded-full blur-xl"></div>
                                    <div class="relative z-10 flex items-center gap-4">
                                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-xl border border-white/20 shadow-inner">
                                            <i class="fas fa-crown"></i>
                                        </div>
                                        <div>
                                            <h2 class="text-xl font-black text-white leading-tight">Top Students</h2>
                                            <p class="text-indigo-100 text-xs font-medium opacity-90">Berdasarkan Poin Tertinggi</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- List Top 5 --}}
                                <div class="p-4 flex flex-col gap-2">
                                    @forelse($leaderboard as $index => $student)
                                        @php
                                            $rank = $index + 1;
                                            $rankStyle = match($rank) {
                                                1 => ['bg'=>'bg-yellow-50', 'text'=>'text-yellow-600', 'border'=>'border-yellow-200', 'icon'=>'🥇'],
                                                2 => ['bg'=>'bg-gray-50', 'text'=>'text-gray-600', 'border'=>'border-gray-200', 'icon'=>'🥈'],
                                                3 => ['bg'=>'bg-orange-50', 'text'=>'text-orange-600', 'border'=>'border-orange-200', 'icon'=>'🥉'],
                                                default => ['bg'=>'bg-white', 'text'=>'text-gray-400', 'border'=>'border-transparent', 'icon'=>'#'.$rank]
                                            };
                                        @endphp
                                        <div class="flex items-center gap-3 p-3 rounded-2xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100 group">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold border {{ $rankStyle['bg'] }} {{ $rankStyle['border'] }} {{ $rankStyle['text'] }}">
                                                {{ $rankStyle['icon'] }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-sm font-bold text-gray-900 truncate">{{ $student->name }}</h4>
                                                <p class="text-[10px] text-gray-400 font-medium truncate">{{ $student->email }}</p>
                                            </div>

                                            {{-- BAGIAN INI SUDAH DISAMAKAN DENGAN MODAL (DINAMIS) --}}
                                            <div class="text-right flex flex-col items-end">
                                                <span class="block text-sm font-black text-gray-800">{{ number_format($student->total_points ?? 0) }} XP</span>
                                                <div class="mt-1 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full border shadow-sm {{ $student->rank_color }}">
                                                    <i class="{{ $student->rank_image }} text-[9px]"></i>
                                                    <span class="text-[9px] font-black uppercase tracking-wide">{{ $student->rank_name }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="py-8 text-center text-gray-400 text-sm">Belum ada data siswa.</div>
                                    @endforelse
                                </div>

                                {{-- Footer: Tombol Buka Modal Alpine --}}
                                <div class="bg-gray-50/50 p-3 text-center border-t border-gray-100">
                                    <button @click="showLeaderboardModal = true" class="inline-flex items-center gap-1 text-xs font-bold text-[#5454FF] hover:text-indigo-700 hover:underline transition-colors w-full justify-center py-2">
                                        Lihat Semua Siswa <i class="fas fa-arrow-right text-[10px] ml-1"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </main>
            </div>
        </div>

        {{-- ======================================================= --}}
        {{-- MODAL ALPINE JS (DAFTAR SEMUA SISWA) --}}
        {{-- ======================================================= --}}
        <div x-show="showLeaderboardModal"
            style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">

            {{-- Backdrop --}}
            <div x-show="showLeaderboardModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
                @click="showLeaderboardModal = false"></div>

            {{-- Modal Panel --}}
            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                <div x-show="showLeaderboardModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-[32px] bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-gray-100">

                    {{-- Header Modal --}}
                    <div class="bg-white px-8 py-6 border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
                        <div>
                            <h3 class="text-2xl font-black text-gray-900" id="modal-title">Peringkat Seluruh Siswa 🏆</h3>
                            <p class="text-sm text-gray-500 mt-1">Daftar lengkap perolehan poin dan peringkat siswa.</p>
                        </div>
                        <button @click="showLeaderboardModal = false" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-900 flex items-center justify-center transition-all">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>

                    {{-- Isi Modal (Tabel Scrollable) --}}
                    <div class="bg-white px-8 py-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50 sticky top-0 z-10">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider rounded-l-xl">Rank</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Siswa</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Level / Badge</th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider rounded-r-xl">Total XP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 bg-white">
                                @foreach($allStudents as $index => $student)
                                    @php
                                        $rank = $index + 1;
                                        $rankBadge = match($rank) {
                                            1 => 'bg-yellow-100 text-yellow-700 border-yellow-200 shadow-sm',
                                            2 => 'bg-gray-100 text-gray-700 border-gray-200 shadow-sm',
                                            3 => 'bg-orange-100 text-orange-700 border-orange-200 shadow-sm',
                                            default => 'bg-white text-gray-400 border-gray-100'
                                        };
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition-colors group">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border {{ $rankBadge }}">
                                                @if($rank <= 3) <i class="fas fa-crown text-[10px] mr-0.5"></i> @endif
                                                {{ $rank }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <img class="h-10 w-10 rounded-full object-cover border-2 border-white shadow-sm"
                                                        src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=random&bold=true"
                                                        alt="">
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-gray-900">{{ $student->name }}</div>
                                                    <div class="text-xs text-gray-400 font-medium">{{ $student->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{-- BAGIAN INI SUDAH DISAMAKAN DENGAN WIDGET (DINAMIS) --}}
                                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border shadow-sm {{ $student->rank_color }}">
                                                <i class="{{ $student->rank_image }} text-xs"></i>
                                                <span class="text-xs font-black tracking-wide uppercase">{{ $student->rank_name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <span class="text-sm font-black text-gray-800">{{ number_format($student->total_points ?? 0) }}</span>
                                            <span class="text-[10px] font-bold text-gray-400 ml-0.5">XP</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($allStudents->count() >= 100)
                            <div class="text-center mt-6">
                                <span class="text-xs text-gray-400">Menampilkan 100 siswa teratas.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Script Mobile Sidebar --}}
    <script>
        const btn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobileOverlay');

        function toggleSidebar() {
            if(sidebar) sidebar.classList.toggle('-translate-x-full');
            if(overlay) {
                overlay.classList.toggle('hidden');
                setTimeout(() => overlay.classList.toggle('opacity-0'), 10);
            }
        }
        if(btn) btn.addEventListener('click', toggleSidebar);
        if(overlay) overlay.addEventListener('click', toggleSidebar);
    </script>

    {{-- Pastikan Alpine.js dimuat --}}
    <script src="//unpkg.com/alpinejs" defer></script>

@endsection
