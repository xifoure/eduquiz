@extends('layouts.organization')


@section('content')
    <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative bg-[#F8F9FD]">

        <header class="w-full py-6 px-6 md:px-10 flex items-center justify-between bg-[#F8F9FD] sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <h2 class="text-xl md:text-2xl font-bold italic text-gray-900 tracking-tight">Panel Organisasi</h2>
            </div>

            <div class="relative">
                <button id="profileButton" class="flex items-center gap-2 md:gap-4 cursor-pointer hover:bg-white p-2 rounded-xl transition-all duration-200 border border-transparent hover:border-gray-100 hover:shadow-sm focus:outline-none group">
                    <div class="text-right hidden sm:block">
                        <p class="text-base font-bold text-gray-900 leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">ORGANIZATION</p>
                    </div>
                    <div class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-[#5454FF] flex items-center justify-center text-white font-bold text-lg shadow-sm border-2 border-white overflow-hidden relative">
                         <span class="z-10">{{ substr(Auth::user()->name, 0, 2) }}</span>
                    </div>
                    <i id="profileChevron" class="fas fa-chevron-down text-gray-400 text-xs ml-1 transition-transform duration-300 group-hover:text-gray-600"></i>
                </button>

                <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden transform transition-all duration-200 origin-top-right ring-1 ring-black ring-opacity-5 focus:outline-none">
                    <div class="px-5 py-4 border-b border-gray-50 bg-gray-50">
                        <p class="text-sm font-bold text-gray-900">Akun Organisasi</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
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

            <div class="mb-8 mt-2">
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-3 tracking-tight">Halo, {{ Auth::user()->name }}! 👋</h1>
                <p class="text-gray-500 text-sm md:text-base font-medium">Kelola kuis dan anggota organisasi Anda di sini.</p>
            </div>

            <div class="relative overflow-hidden rounded-[24px] bg-gradient-to-br from-[#1e1b4b] via-[#312e81] to-[#4338ca] p-8 text-white shadow-2xl shadow-indigo-200 mb-10">
                <div class="absolute top-0 right-0 -mt-10 -mr-10 h-64 w-64 rounded-full bg-white opacity-5 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -mb-10 -ml-10 h-40 w-40 rounded-full bg-indigo-500 opacity-20 blur-2xl"></div>

                <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="text-center md:text-left flex-1">
                        <div class="flex items-center justify-center md:justify-start gap-2 mb-2">
                            <div class="p-2 bg-white/10 rounded-lg">
                                <i class="fas fa-fingerprint text-yellow-300 text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold tracking-tight">Kode Organisasi</h3>
                        </div>
                        <p class="text-indigo-200 text-sm max-w-md">
                            Bagikan kode unik ini kepada peserta agar mereka bisa mendaftar masuk ke organisasi Anda.
                        </p>
                    </div>

                    <div class="flex flex-col items-center md:items-end gap-2">
                        <span class="text-indigo-200 text-[10px] font-bold uppercase tracking-widest mb-1 opacity-80">
                            Kode Akses
                        </span>
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-1.5 flex items-center shadow-lg transition-transform hover:scale-[1.02]">
                            <div class="bg-white px-5 py-2 rounded-lg shadow-sm border border-indigo-50">
                                <span class="font-mono text-2xl md:text-3xl font-bold text-indigo-900 tracking-widest" id="orgIdText">
                                    ORG-{{ str_pad($mainOrgId, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                            <div class="h-8 w-px bg-white/30 mx-2"></div>
                            <button onclick="copyToClipboard()" class="px-3 py-2 text-white hover:text-yellow-300 transition-colors flex items-center justify-center group relative" title="Salin Kode">
                                <i class="fas fa-copy text-xl group-active:scale-90 transition-transform"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8 mb-8">
                <div class="bg-white p-6 rounded-[24px] shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] flex items-center relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                    <div class="h-20 w-20 rounded-2xl bg-[#5454FF] flex items-center justify-center text-white shadow-lg shadow-indigo-200 z-10 mr-6">
                        <i class="fas fa-users text-3xl"></i>
                    </div>
                    <div class="z-10">
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Anggota Organisasi</p>
                        <p class="text-5xl font-extrabold text-gray-900">{{ $totalPeserta ?? 0 }}</p>
                    </div>
                    <div class="absolute -right-6 -top-6 h-32 w-32 rounded-full bg-indigo-50 opacity-60"></div>
                </div>

                <div class="bg-white p-6 rounded-[24px] shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] flex items-center relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                    <div class="h-20 w-20 rounded-2xl bg-[#FFC107] flex items-center justify-center text-gray-900 shadow-lg shadow-yellow-100 z-10 mr-6">
                        <i class="fas fa-book-open text-3xl"></i>
                    </div>
                    <div class="z-10">
                        <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Kuis Dibuat</p>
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
                            <p class="text-gray-400 text-[10px] font-bold uppercase">Total Soal</p>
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
                    <a href="{{ route('quizzes.create') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-blue-200 transition group">
                        <div class="h-12 w-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fas fa-plus text-xl"></i>
                        </div>
                        <span class="font-bold text-sm text-gray-700">Buat Kuis Baru</span>
                    </a>

                    <a href="{{route('organization.questions.create')}}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-purple-200 transition group">
                        <div class="h-12 w-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fas fa-pen-nib text-xl"></i>
                        </div>
                        <span class="font-bold text-sm text-gray-700">Tambah Soal</span>
                    </a>

                    <a href="{{route('organization.peserta.index')}}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-yellow-200 transition group">
                        <div class="h-12 w-12 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center group-hover:bg-yellow-600 group-hover:text-white transition">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <span class="font-bold text-sm text-gray-700">Lihat Peserta</span>
                    </a>

                     <a href="{{ route('organization.history') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-3 hover:shadow-md hover:border-green-200 transition group">
                        <div class="h-12 w-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition">
                            <i class="fas fa-history text-xl"></i>
                        </div>
                        <span class="font-bold text-sm text-gray-700">Riwayat Hasil</span>
                    </a>
                </div>
            </div>

        </main>
    </div>
@endsection

@push('script')

    <script>
        function copyToClipboard() {
            const idText = document.getElementById('orgIdText').innerText.trim();

            navigator.clipboard.writeText(idText).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Disalin!',
                    text: 'Kode organisasi ' + idText + ' siap dibagikan.',
                    timer: 2000,
                    showConfirmButton: false,
                    backdrop: `rgba(0,0,123,0.4)`
                });
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Gagal menyalin kode.',
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function () {

            // --- 1. Cek Flash Message ---
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    timer: 2500,
                    showConfirmButton: false
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                });
            @endif

            // --- 2. Logika Dropdown Profil (INTERAKTIF) ---
            const profileButton = document.getElementById('profileButton');
            const profileDropdown = document.getElementById('profileDropdown');
            const profileChevron = document.getElementById('profileChevron'); // Ambil elemen ikon

            if(profileButton && profileDropdown) {
                profileButton.addEventListener('click', function (e) {
                    e.stopPropagation();

                    // Toggle Hidden
                    profileDropdown.classList.toggle('hidden');

                    // Toggle Animasi Rotasi pada Chevron
                    if (profileChevron) {
                        profileChevron.classList.toggle('rotate-180');
                    }
                });

                // Tutup saat klik di luar
                document.addEventListener('click', function (e) {
                    if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.add('hidden');

                        // Kembalikan rotasi ikon ke posisi semula
                        if (profileChevron) {
                            profileChevron.classList.remove('rotate-180');
                        }
                    }
                });
            }

            // --- 3. Logika Sidebar Mobile ---
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const closeSidebarBtn = document.getElementById('closeSidebarBtn');
            const sidebar = document.getElementById('sidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');

            function toggleSidebar() {
                if (!sidebar) return;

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

            if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleSidebar(); });
            if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', toggleSidebar);
            if (mobileOverlay) mobileOverlay.addEventListener('click', toggleSidebar);
        });
    </script>
@endpush
