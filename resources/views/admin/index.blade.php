@extends('layouts.admin')

@push('style')
    <style>
        /* --- PERBAIKAN ANIMASI DROPDOWN --- */
        #profileDropdown {
            display: block !important;
            opacity: 0;
            transform: scale(0.95) translateY(-10px);
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #profileDropdown.active {
            opacity: 1;
            transform: scale(1) translateY(0);
            pointer-events: auto;
        }

        /* Animasi rotasi ikon panah */
        #profileButton .fa-chevron-down {
            transition: transform 0.3s ease;
        }

        #profileButton.is-active .fa-chevron-down {
            transform: rotate(180deg);
        }

        /* Mencegah dropdown muncul sekilas saat page load */
        .dropdown-load-hide {
            display: none !important;
        }
    </style>
@endpush

@section('content')
    <div class="w-full">

            <header class="w-full py-6 px-6 md:px-10 flex items-center justify-between bg-[#F8F9FD] sticky top-0 z-20">

                <div class="flex items-center gap-4">
                    <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>

                    <h2 class="text-xl md:text-2xl font-bold italic text-gray-900 tracking-tight">Panel Admin</h2>
                </div>

                <div class="relative">
                    <button id="profileButton" class="flex items-center gap-2 md:gap-4 cursor-pointer hover:bg-white p-2 rounded-xl transition-all duration-200 border border-transparent hover:border-gray-100 hover:shadow-sm focus:outline-none">
                        <div class="text-right hidden sm:block">
                            <p class="text-base font-bold text-gray-900 leading-none">{{ Auth::user()->name ?? 'Admin' }}</p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">SUPERADMIN</p>
                        </div>
                        <div class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-[#FFC107] flex items-center justify-center text-gray-900 font-bold text-lg shadow-sm border-2 border-white overflow-hidden relative">
                             <span class="z-10">{{ substr(Auth::user()->name ?? 'AD', 0, 2) }}</span>
                            <div class="absolute inset-0 bg-black opacity-0 hover:opacity-10 transition-opacity"></div>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 text-xs ml-1"></i>
                    </button>

                    <div id="profileDropdown" class="dropdown-load-hide absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden origin-top-right">
                        <div class="px-5 py-4 border-b border-gray-50 bg-gray-50">
                            <p class="text-sm font-bold text-gray-900">Akun Saya</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'admin@eduquiz.com' }}</p>
                        </div>
                        <div class="py-2">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-5 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <i class="fas fa-user-cog w-6"></i>
                                <span>Pengaturan Profil</span>
                            </a>
                            <div class="border-t border-gray-50 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-5 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors text-left">
                                    <i class="fas fa-sign-out-alt w-6"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-6 md:px-10 pb-12">

                <div class="mb-10 mt-2">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3 tracking-tight">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}! 👋</h1>
                    <p class="text-gray-500 text-sm md:text-base font-medium">Pantau statistik Eduquiz hari ini secara real-time.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8 mb-8">
                    <div class="bg-white p-6 rounded-[24px] shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] flex items-center relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                        <div class="h-20 w-20 rounded-2xl bg-[#5454FF] flex items-center justify-center text-white shadow-lg shadow-indigo-200 z-10 mr-6">
                            <i class="fas fa-users text-3xl"></i>
                        </div>
                        <div class="z-10">
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Pengguna Terdaftar</p>
                            <p class="text-5xl font-extrabold text-gray-900">{{ $totalPeserta ?? 0 }}</p>
                        </div>
                        <div class="absolute -right-6 -top-6 h-32 w-32 rounded-full bg-indigo-50 opacity-60"></div>
                    </div>

                    <div class="bg-white p-6 rounded-[24px] shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] flex items-center relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                        <div class="h-20 w-20 rounded-2xl bg-[#FFC107] flex items-center justify-center text-gray-900 shadow-lg shadow-yellow-100 z-10 mr-6">
                            <i class="fas fa-book-open text-3xl"></i>
                        </div>
                        <div class="z-10">
                            <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Kuis Aktif</p>
                            <p class="text-5xl font-extrabold text-gray-900">{{ $kuisAktif ?? 0 }}</p>
                        </div>
                        <div class="absolute -right-6 -top-6 h-32 w-32 rounded-full bg-yellow-50 opacity-60"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8 mb-10">
                     <div class="bg-white p-5 rounded-[20px] shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] flex items-center justify-between group hover:-translate-y-1 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="h-14 w-14 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center">
                                <i class="fas fa-layer-group text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-[10px] font-bold uppercase">Total Bank Soal</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalBankSoal ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-[20px] shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] flex items-center justify-between group hover:-translate-y-1 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="h-14 w-14 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                                <i class="fas fa-chart-pie text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-[10px] font-bold uppercase">Rata-rata Skor</p>
                                <p class="text-2xl font-bold text-gray-900">{{ number_format($rataRataSkor ?? 0, 1) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Akses Cepat ⚡</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <a href="{{ route('quizzes.index') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-blue-200 transition group">
                            <div class="h-12 w-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                                <i class="fas fa-list-check text-xl"></i>
                            </div>
                            <span class="font-bold text-sm text-gray-700">Data Kuis</span>
                        </a>

                        <a href="{{ route('admin.bank-soal.index') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-purple-200 transition group">
                            <div class="h-12 w-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition">
                                <i class="fas fa-file-signature text-xl"></i>
                            </div>
                            <span class="font-bold text-sm text-gray-700">Bank Soal</span>
                        </a>

                        <a href="{{ route('badge.index') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-yellow-200 transition group">
                            <div class="h-12 w-12 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center group-hover:bg-yellow-600 group-hover:text-white transition">
                                <i class="fas fa-medal text-xl"></i>
                            </div>
                            <span class="font-bold text-sm text-gray-700">Master Badge</span>
                        </a>

                         <a href="{{ route('quiz.history') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-green-200 transition group">
                            <div class="h-12 w-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition">
                                <i class="fas fa-history text-xl"></i>
                            </div>
                            <span class="font-bold text-sm text-gray-700">Riwayat Kuis</span>
                        </a>
                    </div>
                </div>

            </main>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- LOGIKA DROPDOWN PROFIL (DENGAN ANIMASI) ---
            const profileButton = document.getElementById('profileButton');
            const profileDropdown = document.getElementById('profileDropdown');

            if (profileButton && profileDropdown) {
                profileButton.addEventListener('click', function (e) {
                    e.stopPropagation();
                    // Menghapus class pemblokir tampilan awal
                    profileDropdown.classList.remove('dropdown-load-hide');
                    // Toggle animasi
                    profileDropdown.classList.toggle('active');
                    profileButton.classList.toggle('is-active');
                });

                document.addEventListener('click', function (e) {
                    if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.remove('active');
                        profileButton.classList.remove('is-active');
                    }
                });
            }

            // --- LOGIKA MOBILE MENU (SIDEBAR) ---
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const closeSidebarBtn = document.getElementById('closeSidebarBtn');
            const sidebar = document.getElementById('sidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');

            function toggleSidebar() {
                if (sidebar) {
                    sidebar.classList.toggle('-translate-x-full');

                    if (sidebar.classList.contains('-translate-x-full')) {
                        mobileOverlay.classList.add('hidden');
                        mobileOverlay.classList.remove('opacity-100');
                        mobileOverlay.classList.add('opacity-0');
                    } else {
                        mobileOverlay.classList.remove('hidden');
                        setTimeout(() => {
                            mobileOverlay.classList.remove('opacity-0');
                            mobileOverlay.classList.add('opacity-100');
                        }, 10);
                    }
                }
            }

            if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', toggleSidebar);
            if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', toggleSidebar);
            if (mobileOverlay) mobileOverlay.addEventListener('click', toggleSidebar);
        });
    </script>
@endpush
