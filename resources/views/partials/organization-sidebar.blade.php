<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-gray-100 flex flex-col transform -translate-x-full md:relative md:translate-x-0 transition-all duration-300 ease-in-out h-screen shadow-sm">

    <div class="h-24 flex items-center px-8 flex-shrink-0 justify-between">
        <div class="flex items-center">
            <img src="{{ asset('images/logo-eduquiz.png') }}" alt="EduQuiz Logo"
                class="h-20 w-auto mr-4 filter drop-shadow-sm">
            <span class="text-3xl font-extrabold text-gray-900 tracking-tight">EduQuiz</span>
        </div>
        <button id="closeSidebarBtn" class="md:hidden text-gray-400 hover:text-red-500 transition-colors">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>

    <nav class="flex-1 px-4 space-y-1.5 overflow-y-auto custom-scrollbar">

        <div class="mt-4">
            {{-- Menggunakan route dashboard organization --}}
            <a href="{{ route('dashboard.organization') }}"
                class="flex items-center gap-3 px-5 py-3.5 rounded-2xl transition-all duration-300 group {{ request()->routeIs('dashboard.organization') ? 'bg-[#5454FF] text-white shadow-xl shadow-indigo-100' : 'text-gray-500 hover:bg-indigo-50 hover:text-[#5454FF]' }}">
                <i class="fas fa-th-large text-lg"></i>
                <span class="text-sm font-bold">Dashboard Overview</span>
            </a>
        </div>

        <div class="pt-6">
            <p class="px-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-3">Manajemen Kuis</p>

            {{-- 1. Kategori Soal (Update ke route baru) --}}
            <a href="{{ route('kategori-pelajaran.index') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('kategori-pelajaran.*') ? 'text-[#5454FF] bg-indigo-50/50 font-bold' : 'text-gray-500 hover:text-[#5454FF] hover:bg-gray-50' }}">
                <i class="fas fa-tags text-base"></i>
                <span class="text-sm font-medium">Kategori Soal</span>
            </a>

            {{-- 2. Daftar Kuis (Update ke route baru) --}}
            <a href="{{ route('quizzes.index') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('quizzes.*') ? 'text-[#5454FF] bg-indigo-50/50 font-bold' : 'text-gray-500 hover:text-[#5454FF] hover:bg-gray-50' }}">
                <i class="fas fa-layer-group text-base"></i>
                <span class="text-sm font-medium">Daftar Kuis</span>
            </a>

            <a href="{{ route('organization.questions.index') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('organization.questions.*') ? 'text-[#5454FF] bg-indigo-50 font-bold' : 'text-gray-500 hover:text-[#5454FF] hover:bg-gray-50' }}">
                <i class="fas fa-database text-base"></i>
                <span class="text-sm font-medium">Bank Soal Kuis</span>
            </a>
        </div>

        <div class="pt-6">
            <p class="px-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-3">Sistem Gamifikasi</p>

            <a href="{{ route('organization.badge.index') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('organization.badge.*') ? 'text-[#FFC107] bg-yellow-50 font-bold' : 'text-gray-500 hover:text-[#FFC107] hover:bg-gray-50' }}">
                <i class="fas fa-award text-base"></i>
                <span class="text-sm font-medium">Master Badge</span>
            </a>
        </div>

        <div class="pt-6">
            <p class="px-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-3">Anggota & Laporan</p>

            <a href="{{ route('organization.peserta.index') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('organization.peserta.*') ? 'text-[#5454FF] bg-indigo-50/50 font-bold' : 'text-gray-500 hover:text-[#5454FF] hover:bg-gray-50' }}">
                <i class="fas fa-user-graduate text-base"></i>
                <span class="text-sm font-medium">Data Peserta</span>
            </a>

            <a href="{{ route('organization.history') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('quiz.history') ? 'text-green-600 bg-green-50 font-bold' : 'text-gray-500 hover:text-green-600 hover:bg-gray-50' }}">
                <i class="fas fa-chart-line text-base"></i>
                <span class="text-sm font-medium">Riwayat Hasil</span>
            </a>
        </div>

        <div class="pt-6 mb-10">
            <p class="px-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-3">Sistem</p>

            <a href="{{ route('org-admins.index') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('org-admins.*') ? 'text-[#0F172A] bg-gray-100 font-bold' : 'text-gray-500 hover:text-[#0F172A] hover:bg-gray-50' }}">
                <i class="fas fa-user-shield text-base"></i>
                <span class="text-sm font-medium">Kelola Admin</span>
            </a>

            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-4 px-5 py-3 rounded-2xl transition-all group {{ request()->routeIs('profile.edit') ? 'text-[#0F172A] bg-gray-100 font-bold' : 'text-gray-500 hover:text-[#0F172A] hover:bg-gray-50' }}">
                <i class="fas fa-sliders text-base"></i>
                <span class="text-sm font-medium">Profil Organisasi</span>
            </a>
        </div>
    </nav>

    <div class="p-6 bg-white border-t border-gray-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex items-center justify-center w-full px-5 py-4 bg-[#0F172A] text-white rounded-2xl font-bold hover:bg-[#1e293b] transition-all duration-300 shadow-lg shadow-gray-200 group">
                <i class="fas fa-door-open mr-3 text-red-400 group-hover:text-red-500 transition-colors"></i>
                <span class="text-sm tracking-wide">Keluar Aplikasi</span>
            </button>
        </form>
    </div>
</aside>
