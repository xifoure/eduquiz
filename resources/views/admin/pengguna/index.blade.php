@extends('layouts.admin')

@section('content')

    <div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity opacity-0 backdrop-blur-sm"></div>

    <div class="flex h-screen overflow-hidden bg-[#F8F9FD]">

        

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">

            {{-- Header Mobile --}}
            <header class="md:hidden bg-white/90 backdrop-blur-sm border-b border-gray-100 p-4 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button id="mobileMenuBtn" class="text-gray-600 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <span class="font-extrabold text-gray-900">Data Pengguna</span>
                </div>
            </header>

            <main class="p-6 md:p-8 max-w-7xl mx-auto w-full">

                {{-- HEADER & STATS --}}
                <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Data Pengguna</h1>
                        <p class="text-gray-500 mt-2 font-medium">Kelola data Peserta dan Mitra Organisasi dalam satu pintu.</p>
                    </div>

                    {{-- Mini Stat Card --}}
                    <div class="bg-white px-6 py-4 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-5 hover:shadow-md transition-shadow">
                        <div class="h-12 w-12 rounded-full bg-[#E0E7FF] text-[#5454FF] flex items-center justify-center text-xl">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">Total Terdaftar</p>
                            <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $groupedUsers->flatten()->count() }} <span class="text-sm font-medium text-gray-400">Akun</span></p>
                        </div>
                    </div>
                </div>

                {{-- LIST PENGGUNA --}}
                <div class="space-y-8">
                    @foreach($groupedUsers as $orgId => $users)
                        @php
                            $isMitra = $orgId === 'mitra';
                            $isUmum = $orgId === 'umum';
                            $headerClass = $isMitra ? 'bg-gradient-to-r from-orange-50 to-white border-orange-100' : ($isUmum ? 'bg-gray-50 border-gray-200' : 'bg-white border-indigo-50');
                            $iconClass = $isMitra ? 'bg-orange-100 text-orange-600' : 'bg-[#F0F2FF] text-[#5454FF]';
                        @endphp

                        <div class="bg-white rounded-[24px] border border-gray-100 shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300">

                            {{-- CARD HEADER --}}
                            <div class="px-6 py-5 {{ $headerClass }} border-b flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-2xl {{ $iconClass }} flex items-center justify-center text-xl shadow-sm">
                                        <i class="fas {{ $isMitra ? 'fa-briefcase' : ($isUmum ? 'fa-user-tag' : 'fa-building') }}"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                                            @if($isMitra)
                                                Mitra & Organisasi
                                                <i class="fas fa-certificate text-orange-500 text-sm" title="Verified"></i>
                                            @elseif($isUmum)
                                                Peserta Umum
                                            @else
                                                {{ $orgAdmins[$orgId]->name ?? 'Organisasi' }}
                                            @endif
                                        </h3>
                                        <p class="text-xs text-gray-500 font-medium mt-0.5">
                                            {{ $isMitra ? 'Akun pengelola Organisasi/Hima' : ($isUmum ? 'Peserta tanpa organisasi' : 'ID Admin: ORG-'.str_pad($orgId, 4, '0', STR_PAD_LEFT)) }}
                                        </p>
                                    </div>
                                </div>
                                <span class="px-4 py-1.5 rounded-full text-xs font-bold {{ $isMitra ? 'bg-orange-100 text-orange-700' : 'bg-[#E0E7FF] text-[#5454FF]' }}">
                                    {{ $users->count() }} Anggota
                                </span>
                            </div>

                            {{-- TABLE --}}
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse min-w-[800px]">
                                    <thead>
                                        <tr class="bg-white border-b border-gray-50 text-[11px] uppercase text-gray-400 font-extrabold tracking-wider">
                                            <th class="px-8 py-4">Profil</th>
                                            <th class="px-6 py-4">Role</th>
                                            <th class="px-6 py-4">Kontak</th>
                                            <th class="px-6 py-4">Bergabung</th>
                                            <th class="px-6 py-4 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($users as $user)
                                        <tr class="hover:bg-[#F8F9FD] transition duration-200 group">
                                            <td class="px-8 py-4">
                                                <div class="flex items-center gap-4">
                                                    <div class="relative">
                                                        @if($user->avatar)
                                                            <img src="{{ asset('storage/'.$user->avatar) }}" class="h-10 w-10 rounded-full object-cover border-2 border-white shadow-sm ring-1 ring-gray-100">
                                                        @else
                                                            <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-gray-500 text-sm border-2 border-white shadow-sm">
                                                                {{ substr($user->name, 0, 2) }}
                                                            </div>
                                                        @endif
                                                        @if($user->hasRole('organization'))
                                                            <div class="absolute -bottom-1 -right-1 bg-orange-500 text-white h-4 w-4 rounded-full flex items-center justify-center text-[8px] border border-white">
                                                                <i class="fas fa-crown"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <p class="font-bold text-gray-900 text-sm group-hover:text-[#5454FF] transition">{{ $user->name }}</p>
                                                        <p class="text-[10px] text-gray-400 font-mono">ID: {{ $user->id }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if($user->hasRole('organization'))
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold bg-orange-50 text-orange-700 border border-orange-100 tracking-wide uppercase">
                                                        ORGANIZATION
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100 tracking-wide uppercase">
                                                        PESERTA
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-2 text-xs font-medium text-gray-600 bg-gray-50 px-2 py-1.5 rounded-lg w-fit">
                                                    <i class="far fa-envelope text-gray-400"></i> {{ $user->email }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-xs font-bold text-gray-700">{{ $user->created_at->format('d M Y') }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex items-center justify-center gap-2 opacity-60 group-hover:opacity-100 transition-opacity">

                                                    {{-- Tombol Lihat --}}
                                                    <a href="{{ route('data-pengguna.show', $user->id) }}" class="h-8 w-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition" title="Lihat">
                                                        <i class="fas fa-eye text-xs"></i>
                                                    </a>

                                                    {{-- Tombol Edit --}}
                                                    <a href="{{ route('data-pengguna.edit', $user->id) }}" class="h-8 w-8 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center hover:bg-yellow-500 hover:text-white transition" title="Edit">
                                                        <i class="fas fa-pen text-xs"></i>
                                                    </a>

                                                    {{-- Tombol Hapus (Panggil Script) --}}
                                                    <button type="button" onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}')" class="h-8 w-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition" title="Hapus">
                                                        <i class="fas fa-trash-alt text-xs"></i>
                                                    </button>

                                                    {{-- Form Hapus Hidden --}}
                                                    <form id="delete-form-{{ $user->id }}" action="{{ route('data-pengguna.destroy', $user->id) }}" method="POST" class="hidden">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </main>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT --}}
    <script>
        // Toggle Sidebar Mobile
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Sidebar Logic
            const btn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');

            function toggle() {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
                setTimeout(() => overlay.classList.toggle('opacity-0'), 10);
            }
            if(btn) btn.addEventListener('click', toggle);
            if(overlay) overlay.addEventListener('click', toggle);

            // ===============================================
            // 2. LOGIC NOTIFIKASI SUKSES (DARI CONTROLLER)
            // ===============================================
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2000, // Otomatis tutup dalam 2 detik
                    timerProgressBar: true,
                    background: '#fff',
                    customClass: {
                        popup: 'rounded-[20px] shadow-xl',
                        title: 'text-gray-900 font-bold',
                        htmlContainer: 'text-gray-600'
                    }
                });
            @endif
        });

        // ===============================================
        // 3. LOGIC POPUP KONFIRMASI HAPUS
        // ===============================================
        function confirmDelete(userId, userName) {
            Swal.fire({
                title: 'Hapus Pengguna?',
                text: "Anda akan menghapus data milik: " + userName,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: '#fff',
                customClass: {
                    popup: 'rounded-[20px] shadow-xl',
                    confirmButton: 'px-5 py-2.5 rounded-xl font-bold text-sm shadow-red-200',
                    cancelButton: 'px-5 py-2.5 rounded-xl font-bold text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + userId).submit();
                }
            });
        }
    </script>
@endsection
