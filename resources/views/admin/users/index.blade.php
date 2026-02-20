@extends('layouts.admin')

@push('style')
    <style>
        /* Memastikan transisi properti transform berjalan lancar */
        .rotate-180 {
            transform: rotate(180deg);
        }
    </style>
@endpush

@section('content')
    {{-- Overlay Mobile --}}
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:hidden transition-opacity opacity-0"></div>

    <div class="flex h-screen overflow-hidden bg-[#F8F9FD]">

        {{-- KONTEN UTAMA --}}
        <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">

            <header class="w-full py-5 px-6 md:px-10 flex items-center justify-between bg-[#F8F9FD] sticky top-0 z-20">

                {{-- Kiri: Toggle Sidebar & Judul --}}
                <div class="flex items-center gap-4">
                    <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-gray-900 focus:outline-none transition-transform active:scale-95">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-gray-900 tracking-tight italic">Kelola Admin</h2>
                        <p class="text-[10px] text-gray-400 font-medium hidden sm:block">Manajemen User & Hak Akses</p>
                    </div>
                </div>

                {{-- Kanan: Profil Dropdown Interaktif --}}
                <div class="relative">
                    <button id="profileButton" class="group flex items-center gap-3 cursor-pointer hover:bg-white p-1.5 pr-3 rounded-2xl transition-all border border-transparent hover:border-gray-100 hover:shadow-sm">

                        {{-- Info User --}}
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-gray-900 group-hover:text-[#5454FF] transition-colors">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">
                                @if(Auth::user()->hasRole('admin')) SUPER ADMIN
                                @elseif(Auth::user()->hasRole('organization')) MITRA
                                @else ADMIN @endif
                            </p>
                        </div>

                        {{-- Avatar --}}
                        <div class="relative">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="h-10 w-10 rounded-full object-cover border-2 border-white shadow-sm ring-2 ring-gray-100 group-hover:ring-[#5454FF]/20 transition-all">
                            @else
                                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-[#FFC107] to-[#FFD54F] text-yellow-900 flex items-center justify-center font-bold text-sm border-2 border-white shadow-sm ring-2 ring-gray-100 group-hover:ring-[#5454FF]/20 transition-all">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                            @endif
                            <div class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-green-500 border-2 border-white"></div>
                        </div>

                        <i id="profileArrow" class="fas fa-chevron-down text-[10px] text-gray-300 group-hover:text-gray-500 transition-transform duration-300"></i>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div id="profileDropdown" class="hidden opacity-0 scale-95 absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] border border-gray-100 z-50 overflow-hidden transition-all duration-200 origin-top-right transform">

                        <div class="px-5 py-4 border-b border-gray-50 sm:hidden bg-gray-50/50">
                            <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="p-2 space-y-1">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-600 rounded-xl hover:bg-[#F8F9FD] hover:text-[#5454FF] transition-colors group">
                                <i class="fas fa-user-circle text-gray-400 group-hover:text-[#5454FF] transition-colors"></i>
                                Profil Saya
                            </a>
                            <a href="{{ route('dashboard.admin') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-600 rounded-xl hover:bg-[#F8F9FD] hover:text-[#5454FF] transition-colors group">
                                <i class="fas fa-chart-pie text-gray-400 group-hover:text-[#5454FF] transition-colors"></i>
                                Dashboard
                            </a>
                        </div>

                        <div class="border-t border-gray-50 p-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-red-600 rounded-xl hover:bg-red-50 transition-colors group">
                                    <i class="fas fa-sign-out-alt group-hover:scale-110 transition-transform"></i>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-6 md:px-10 pb-12">

                {{-- NOTIFIKASI --}}
                @if(session('success'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({icon: 'success', title: 'Berhasil', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false, background: '#fff', customClass: { popup: 'rounded-[20px]' }});
                        });
                    </script>
                @endif
                @if(session('error'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({icon: 'error', title: 'Gagal', text: "{{ session('error') }}", background: '#fff', customClass: { popup: 'rounded-[20px]' }});
                        });
                    </script>
                @endif

                <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Administrator</h1>
                        <p class="text-gray-500 mt-2 text-sm">Kelola siapa saja yang memiliki akses penuh ke sistem EduQuiz.</p>
                    </div>
                    <button onclick="openModal()" class="bg-[#0F172A] hover:bg-gray-800 text-white px-6 py-3 rounded-xl font-bold shadow-lg transition-all flex items-center gap-2 group">
                        <div class="bg-white/20 p-1 rounded-full group-hover:bg-white/30 transition"><i class="fas fa-plus text-xs"></i></div>
                        <span>Tambah Admin</span>
                    </button>
                </div>

                {{-- STATS --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-5 rounded-[20px] shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl"><i class="fas fa-users-cog"></i></div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase">Total Admin</p>
                            <p class="text-2xl font-extrabold text-gray-900">{{ $admins->count() }}</p>
                        </div>
                    </div>
                </div>

                {{-- TABLE --}}
                <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[800px]">
                            <thead>
                                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase text-gray-400 font-extrabold tracking-wider">
                                    <th class="px-8 py-5">Administrator & Email</th>
                                    <th class="px-6 py-5">Tanggal Bergabung</th>
                                    <th class="px-6 py-5">Status</th>
                                    <th class="px-6 py-5 text-right pr-8">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($admins as $admin)
                                <tr class="hover:bg-gray-50/80 transition duration-150">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-4">
                                            @php
                                                $colors = ['bg-red-100 text-red-600', 'bg-blue-100 text-blue-600', 'bg-green-100 text-green-600', 'bg-purple-100 text-purple-600', 'bg-yellow-100 text-yellow-600'];
                                                $colorClass = $colors[$loop->index % count($colors)];
                                            @endphp
                                            <div class="h-12 w-12 rounded-full {{ $colorClass }} flex items-center justify-center font-bold text-lg border-2 border-white shadow-sm flex-shrink-0">
                                                {{ substr($admin->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-900 text-sm">{{ $admin->name }}</p>
                                                <p class="text-xs text-gray-500 font-medium mt-0.5 flex items-center gap-1">
                                                    <i class="far fa-envelope text-gray-400 text-[10px]"></i> {{ $admin->email }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="text-xs font-bold text-gray-700">{{ $admin->created_at->format('d M Y') }}</span>
                                        <p class="text-[10px] text-gray-400 font-medium">Joined {{ $admin->created_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-700 border border-yellow-200 uppercase tracking-wide">
                                            SUPER ADMIN
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right pr-8">
                                        @if(Auth::id() != $admin->id)
                                            <button type="button" onclick="confirmDeleteAdmin('{{ $admin->id }}', '{{ $admin->name }}')" class="h-10 w-10 rounded-xl flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all border border-transparent hover:border-red-100 ml-auto" title="Hapus Akses">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                            <form id="delete-admin-form-{{ $admin->id }}" action="{{ route('admin-users.destroy', $admin->id) }}" method="POST" class="hidden">
                                                @csrf @method('DELETE')
                                            </form>
                                        @else
                                            <span class="text-xs font-bold text-gray-300 italic">Akun Saya</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($admins->isEmpty())
                        <div class="p-10 text-center">
                            <div class="h-20 w-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300 text-3xl"><i class="fas fa-user-slash"></i></div>
                            <h3 class="text-lg font-bold text-gray-900">Belum ada admin lain</h3>
                            <p class="text-gray-500 text-sm">Tambahkan admin baru untuk membantu mengelola sistem.</p>
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    {{-- MODAL TAMBAH ADMIN --}}
    <div id="addAdminModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300 backdrop-blur-sm">
        <div class="bg-white rounded-[32px] shadow-2xl w-full max-w-lg p-8 transform scale-95 transition-transform duration-300 relative border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900">Admin Baru</h2>
                    <p class="text-gray-500 text-sm mt-1">Berikan akses pengelolaan penuh.</p>
                </div>
                <button onclick="closeModal()" class="h-10 w-10 rounded-full bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-500 transition"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('admin-users.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"><i class="fas fa-user"></i></div>
                        <input type="text" name="name" required class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-0 transition-all font-medium placeholder-gray-400" placeholder="Contoh: Budi Santoso">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"><i class="fas fa-envelope"></i></div>
                        <input type="email" name="email" required class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-0 transition-all font-medium placeholder-gray-400" placeholder="email@eduquiz.com">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"><i class="fas fa-lock"></i></div>
                            <input type="password" name="password" required class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-0 transition-all font-medium" placeholder="••••••">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"><i class="fas fa-lock"></i></div>
                            <input type="password" name="password_confirmation" required class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-0 transition-all font-medium" placeholder="••••••">
                        </div>
                    </div>
                </div>
                <div class="bg-yellow-50 border border-yellow-100 p-4 rounded-xl flex items-start gap-3">
                    <i class="fas fa-shield-alt text-yellow-600 mt-0.5"></i>
                    <div>
                        <p class="text-xs font-bold text-gray-800">Hak Akses Super Admin</p>
                        <p class="text-[10px] text-gray-500 mt-0.5">User ini dapat mengelola kuis, soal, dan menghapus admin lain.</p>
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-[#0F172A] hover:bg-gray-800 text-white py-4 rounded-xl font-bold shadow-lg transition-transform hover:scale-[1.01] flex justify-center items-center gap-2">
                        <span>Simpan & Beri Akses</span>
                        <i class="fas fa-arrow-right text-sm"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ==================
            // 1. DROPDOWN
            // ==================
            const profileButton = document.getElementById('profileButton');
            const profileDropdown = document.getElementById('profileDropdown');
            const profileArrow = document.getElementById('profileArrow');

            if(profileButton && profileDropdown) {
                function openDropdown() {
                    profileDropdown.classList.remove('hidden');
                    setTimeout(() => {
                        profileDropdown.classList.remove('opacity-0', 'scale-95');
                        profileDropdown.classList.add('opacity-100', 'scale-100');
                        if(profileArrow) profileArrow.style.transform = 'rotate(180deg)';
                    }, 10);
                }

                function closeDropdown() {
                    profileDropdown.classList.remove('opacity-100', 'scale-100');
                    profileDropdown.classList.add('opacity-0', 'scale-95');
                    if(profileArrow) profileArrow.style.transform = 'rotate(0deg)';

                    setTimeout(() => {
                        profileDropdown.classList.add('hidden');
                    }, 200);
                }

                profileButton.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (profileDropdown.classList.contains('hidden')) {
                        openDropdown();
                    } else {
                        closeDropdown();
                    }
                });

                document.addEventListener('click', function (e) {
                    if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                        if (!profileDropdown.classList.contains('hidden')) {
                            closeDropdown();
                        }
                    }
                });
            }

            // ==================
            // 2. SIDEBAR MOBILE
            // ==================
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');

            function toggleSidebar() {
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
            if (mobileOverlay) mobileOverlay.addEventListener('click', toggleSidebar);

            // ==================
            // 3. MODAL TAMBAH ADMIN
            // ==================
            const modal = document.getElementById('addAdminModal');
            const modalContent = modal.querySelector('div');

            window.openModal = function() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }, 10);
            };

            window.closeModal = function() {
                modal.classList.add('opacity-0');
                modalContent.classList.remove('scale-100');
                modalContent.classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                }, 300);
            };

            // ==================
            // 4. HAPUS ADMIN (SWEETALERT)
            // ==================
            window.confirmDeleteAdmin = function(id, name) {
                Swal.fire({
                    title: 'Hapus Admin?',
                    text: "Anda akan menghapus akses admin untuk: " + name,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#EF4444',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    background: '#fff',
                    customClass: { popup: 'rounded-[20px]' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-admin-form-' + id).submit();
                    }
                });
            };
        });
    </script>
@endpush
