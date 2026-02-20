@extends('layouts.organization')

@push('style')
    <style>
        .rotate-180 { transform: rotate(180deg); }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #5454FF; border-radius: 10px; }
    </style>
@endpush

@section('content')
<div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">

    {{-- HEADER --}}
    <header class="w-full py-5 px-6 md:px-10 flex items-center justify-between bg-white/90 backdrop-blur-sm sticky top-0 z-30 border-b border-gray-100">
        <div class="flex items-center gap-4">
            <button id="mobileMenuBtn" class="md:hidden text-gray-600 focus:outline-none"><i class="fas fa-bars text-xl"></i></button>
            <div>
                <h2 class="text-xl md:text-2xl font-extrabold text-gray-900 tracking-tight italic">Data Peserta</h2>
                <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest">Database Anggota Organisasi</p>
            </div>
        </div>

        {{-- PROFILE DROPDOWN --}}
        <div class="relative">
            <button id="profileButton" class="group flex items-center gap-3 p-1.5 pr-3 rounded-2xl hover:bg-gray-50 transition-all border border-transparent">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">ORGANIZATION</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-[#5454FF] to-[#8080FF] text-white flex items-center justify-center font-bold text-sm border-2 border-white shadow-sm ring-1 ring-gray-100 group-hover:ring-[#5454FF]/20 transition-all">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
            </button>
        </div>
    </header>

    <main class="p-6 md:p-10 max-w-7xl mx-auto w-full">

        {{-- PAGE TITLE & SEARCH --}}
        <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Anggota</h1>
                <p class="text-gray-500 mt-2 font-medium">Pantau profil, kelola akses, dan setujui permintaan bergabung.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                {{-- Tombol Export (Hanya muncul di tab Active) --}}
                @if($status == 'active')
                <a href="{{ route('organization.peserta.export') }}" class="flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-xl font-bold text-sm hover:bg-green-700 transition-all shadow-sm">
                    <i class="fas fa-file-excel"></i> <span>Export Data</span>
                </a>
                @endif

                {{-- Search Form --}}
                <form action="{{ route('organization.peserta.index') }}" method="GET" class="flex-1 md:w-72">
                    {{-- Hidden input agar saat search tab tidak berubah --}}
                    <input type="hidden" name="status" value="{{ $status }}">
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-11 pr-4 py-2.5 bg-white border border-gray-100 rounded-xl text-sm font-medium focus:ring-2 focus:ring-[#5454FF]/20 focus:border-[#5454FF] shadow-sm transition-all"
                            placeholder="Cari data...">
                    </div>
                </form>
            </div>
        </div>

        {{-- TAB NAVIGATION (BARU) --}}
        <div class="flex items-center gap-6 mb-8 border-b border-gray-100">
            <a href="{{ route('organization.peserta.index', ['status' => 'active']) }}"
               class="pb-3 px-2 text-sm font-bold border-b-[3px] transition-all flex items-center gap-2 {{ $status == 'active' ? 'border-[#5454FF] text-[#5454FF]' : 'border-transparent text-gray-400 hover:text-gray-600' }}">
                <i class="fas fa-users"></i> Anggota Aktif
            </a>

            <a href="{{ route('organization.peserta.index', ['status' => 'pending']) }}"
               class="pb-3 px-2 text-sm font-bold border-b-[3px] transition-all flex items-center gap-2 {{ $status == 'pending' ? 'border-[#5454FF] text-[#5454FF]' : 'border-transparent text-gray-400 hover:text-gray-600' }}">
                <i class="fas fa-user-clock"></i> Permintaan Bergabung
                @if(isset($pendingCount) && $pendingCount > 0)
                    <span class="ml-1 px-2 py-0.5 rounded-full bg-red-500 text-white text-[10px] leading-none shadow-sm">{{ $pendingCount }}</span>
                @endif
            </a>
        </div>

        {{-- STATISTIC WIDGETS (Hanya tampil jika active) --}}
        @if($status == 'active')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-[28px] shadow-sm border border-gray-100 flex items-center gap-5 hover:shadow-md transition-shadow border-l-4 border-l-[#5454FF]">
                <div class="h-14 w-14 rounded-2xl bg-indigo-50 text-[#5454FF] flex items-center justify-center text-2xl shadow-sm"><i class="fas fa-users"></i></div>
                <div>
                    <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">Anggota Terdaftar</p>
                    <p class="text-2xl font-black text-gray-900 leading-none mt-1">{{ $daftarPeserta->total() }} <span class="text-xs font-medium text-gray-400 italic">User</span></p>
                </div>
            </div>
        </div>
        @endif

        {{-- TABLE SECTION --}}
        <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm overflow-hidden transition-all duration-300">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[1000px]">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100 text-[11px] uppercase text-gray-400 font-black tracking-widest">
                            <th class="px-8 py-6">Profil & Identitas</th>
                            <th class="px-6 py-6">Informasi Kontak</th>
                            <th class="px-6 py-6 text-center">Status</th>
                            {{-- Header Tanggal Dinamis --}}
                            <th class="px-6 py-6">{{ $status == 'pending' ? 'Tgl Request' : 'Tgl Bergabung' }}</th>
                            <th class="px-6 py-6 text-right pr-10">Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($daftarPeserta as $peserta)
                        @php $isOnline = Cache::has('user-is-online-' . $peserta->id); @endphp
                        <tr class="hover:bg-[#F8F9FD] transition duration-200 group">

                            {{-- 1. Kolom Profil --}}
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        @if($peserta->avatar)
                                            <img src="{{ asset('storage/'.$peserta->avatar) }}" class="h-12 w-12 rounded-2xl object-cover border-2 border-white shadow-sm ring-1 ring-gray-100">
                                        @else
                                            <div class="h-12 w-12 rounded-2xl bg-[#5454FF] text-white flex items-center justify-center font-black text-lg shadow-sm border-2 border-white ring-1 ring-gray-100 uppercase">
                                                {{ substr($peserta->name, 0, 2) }}
                                            </div>
                                        @endif

                                        {{-- Status Dot hanya jika Active --}}
                                        @if($status == 'active')
                                            <span class="absolute -bottom-1 -right-1 block h-4 w-4 rounded-full border-2 border-white shadow-sm {{ $isOnline ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm group-hover:text-[#5454FF] transition">{{ $peserta->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-mono tracking-tighter">UID: #{{ str_pad($peserta->id, 5, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- 2. Kolom Kontak --}}
                            <td class="px-6 py-5">
                                <div class="space-y-1">
                                    <p class="text-[11px] text-gray-600 font-medium flex items-center gap-2">
                                        <i class="far fa-envelope text-gray-400 w-4"></i> {{ $peserta->email }}
                                    </p>
                                    @if($peserta->whatsapp)
                                        <p class="text-[11px] text-green-600 font-bold flex items-center gap-2">
                                            <i class="fab fa-whatsapp text-green-500 w-4 text-sm"></i> {{ $peserta->whatsapp }}
                                        </p>
                                    @else
                                        <p class="text-[10px] text-gray-300 italic flex items-center gap-2">
                                            <i class="fas fa-phone-slash w-4"></i> -
                                        </p>
                                    @endif
                                </div>
                            </td>

                            {{-- 3. Kolom Status/Aktivitas --}}
                            <td class="px-6 py-5 text-center">
                                @if($status == 'active')
                                    @if($isOnline)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black bg-green-50 text-green-600 border border-green-100 tracking-wide uppercase">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span> Online
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-bold bg-gray-50 text-gray-400 border border-gray-100 tracking-wide uppercase">
                                            Offline
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-bold bg-yellow-50 text-yellow-600 border border-yellow-100 tracking-wide uppercase">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                @endif
                            </td>

                            {{-- 4. Kolom Tanggal --}}
                            <td class="px-6 py-5 text-xs font-bold text-gray-700">
                                <p>{{ $peserta->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-[9px] text-gray-400 font-medium mt-0.5 uppercase tracking-tighter">{{ $peserta->created_at->diffForHumans() }}</p>
                            </td>

                            {{-- 5. Kolom Aksi --}}
                            <td class="px-6 py-5 text-right pr-10">
                                <div class="flex items-center justify-end gap-2 opacity-30 group-hover:opacity-100 transition-all duration-300 translate-x-2 group-hover:translate-x-0">

                                    @if($status == 'pending')
                                        {{-- AKSI UNTUK PENDING REQUEST --}}

                                        {{-- Tombol Terima --}}
                                        <form action="{{ route('organization.peserta.approve', $peserta->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-[10px] font-bold uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                                                <i class="fas fa-check"></i> Terima
                                            </button>
                                        </form>

                                        {{-- Tombol Tolak --}}
                                        <form action="{{ route('organization.peserta.decline', $peserta->id) }}" method="POST" onsubmit="return confirm('Tolak permintaan bergabung ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="h-8 w-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm border border-red-100" title="Tolak">
                                                <i class="fas fa-times text-xs"></i>
                                            </button>
                                        </form>

                                    @else
                                        {{-- AKSI UNTUK MEMBER AKTIF --}}

                                        <a href="{{ route('organization.peserta.show', $peserta->id) }}" class="h-9 w-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm" title="Lihat Profil">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>
                                        <a href="{{ route('organization.peserta.edit', $peserta->id) }}" class="h-9 w-9 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center hover:bg-yellow-500 hover:text-white transition shadow-sm" title="Edit Data">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>
                                        {{-- [BARU] TOMBOL KICK (KELUARKAN) --}}
                                        <button onclick="confirmKick('{{ $peserta->id }}', '{{ $peserta->name }}')" class="h-9 w-9 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center hover:bg-orange-500 hover:text-white transition shadow-sm" title="Keluarkan dari Organisasi">
                                            <i class="fas fa-door-open text-xs"></i>
                                        </button>
                                        <form id="kick-form-{{ $peserta->id }}" action="{{ route('organization.peserta.kick', $peserta->id) }}" method="POST" class="hidden">
                                            @csrf @method('DELETE')
                                        </form>

                                        {{-- TOMBOL DESTROY (HAPUS PERMANEN) --}}
                                        <button onclick="confirmDelete('{{ $peserta->id }}', '{{ $peserta->name }}')" class="h-9 w-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus Akun Permanen">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                        <form id="delete-form-{{ $peserta->id }}" action="{{ route('organization.peserta.destroy', $peserta->id) }}" method="POST" class="hidden">
                                            @csrf @method('DELETE')
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-24 text-center">
                                <div class="h-20 w-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-5 text-gray-200 text-4xl shadow-inner italic font-black">
                                    <i class="fas {{ $status == 'pending' ? 'fa-inbox' : 'fa-users' }}"></i>
                                </div>
                                <h3 class="text-xl font-black text-gray-900">
                                    {{ $status == 'pending' ? 'Tidak Ada Permintaan' : 'Peserta Kosong' }}
                                </h3>
                                <p class="text-gray-400 text-sm mt-1">
                                    {{ $status == 'pending' ? 'Belum ada siswa yang meminta bergabung saat ini.' : 'Belum ada peserta yang ditemukan.' }}
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-8">
            {{ $daftarPeserta->links() }}
        </div>
    </main>
</div>
@endsection

@push('script')

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // 1. Notifikasi Sukses dari Session
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true,
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-[24px] border border-gray-100 shadow-2xl',
                        title: 'text-gray-900 font-black',
                        htmlContainer: 'text-gray-600 font-medium'
                    },
                    showClass: { popup: 'animate__animated animate__fadeInUp' },
                    hideClass: { popup: 'animate__animated animate__fadeOutDown' }
                });
            @endif

            // 2. Logic Sidebar Mobile
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');

            if(mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                    overlay.classList.toggle('hidden');
                    setTimeout(() => overlay.classList.toggle('opacity-100'), 10);
                });
            }

            if(overlay) {
                overlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    overlay.classList.remove('opacity-100');
                });
            }
        });

        // 1. FUNGSI KONFIRMASI KICK (KELUARKAN)
        window.confirmKick = function(id, name) {
            Swal.fire({
                title: 'Keluarkan Peserta?',
                html: "Anda akan mengeluarkan <b>" + name + "</b> dari organisasi.<br><span class='text-gray-500 text-sm'>Akun siswa <b>TIDAK</b> akan terhapus.</span>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F97316', // Orange
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Keluarkan!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-[24px]',
                    title: 'text-gray-900 font-bold',
                    confirmButton: 'rounded-xl px-4 py-2 font-bold shadow-lg shadow-orange-100',
                    cancelButton: 'rounded-xl px-4 py-2 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('kick-form-' + id).submit();
                }
            });
        };

        // 2. FUNGSI KONFIRMASI DELETE (HAPUS PERMANEN)
        window.confirmDelete = function(id, name) {
            Swal.fire({
                title: 'Hapus Akun Permanen?',
                html: "Anda akan menghapus akun <b>" + name + "</b> beserta semua datanya.<br><span class='text-red-500 font-bold text-sm'>Tindakan ini tidak bisa dibatalkan!</span>",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#EF4444', // Merah
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus Permanen!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-[24px]',
                    title: 'text-gray-900 font-bold',
                    confirmButton: 'rounded-xl px-4 py-2 font-bold shadow-lg shadow-red-100',
                    cancelButton: 'rounded-xl px-4 py-2 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        };
    </script>
@endpush
