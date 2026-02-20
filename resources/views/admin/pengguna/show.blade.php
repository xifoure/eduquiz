@extends('layouts.admin')

@section('content')

    <div class="flex h-screen overflow-hidden bg-[#F8F9FD]">

        <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar">

            {{-- Header Mobile --}}
            <header class="md:hidden bg-white border-b border-gray-100 p-4 flex items-center justify-between sticky top-0 z-20">
                <a href="{{ route('data-pengguna.index') }}" class="text-gray-500 hover:text-gray-900">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <span class="font-bold text-gray-900">Detail Lengkap</span>
            </header>

            <main class="p-6 md:p-8 max-w-7xl mx-auto w-full">

                {{-- Breadcrumb & Actions --}}
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                    <div>
                        <a href="{{ route('data-pengguna.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#5454FF] transition mb-1">
                            <i class="fas fa-arrow-left"></i> Kembali ke Data Pengguna
                        </a>
                        <h1 class="text-2xl font-extrabold text-gray-900">Profil Detail Pengguna</h1>
                    </div>
                    <div class="flex gap-3">
                        {{-- Tombol Edit --}}
                        <a href="{{ route('data-pengguna.edit', $user->id) }}" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition shadow-sm flex items-center gap-2">
                            <i class="fas fa-pen text-xs"></i> Edit Data
                        </a>

                        {{-- 2. Tombol Hapus dengan SweetAlert --}}
                        @if(auth()->id() !== $user->id)
                            <button type="button" onclick="confirmDelete()" class="px-5 py-2.5 bg-red-50 text-red-600 border border-red-100 font-bold rounded-xl hover:bg-red-600 hover:text-white transition shadow-sm flex items-center gap-2">
                                <i class="fas fa-trash-alt text-xs"></i> Hapus
                            </button>

                            {{-- Form Hidden untuk Submit --}}
                            <form id="delete-form" action="{{ route('data-pengguna.destroy', $user->id) }}" method="POST" class="hidden">
                                @csrf @method('DELETE')
                            </form>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- KOLOM KIRI: KARTU PROFIL UTAMA --}}
                    <div class="lg:col-span-1 space-y-6">

                        {{-- Kartu Foto & Role --}}
                        <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-8 text-center relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-br from-[#5454FF] to-[#818CF8]"></div>

                            <div class="relative z-10">
                                <div class="h-32 w-32 rounded-full border-4 border-white shadow-lg bg-white mx-auto flex items-center justify-center overflow-hidden mb-4">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-4xl font-extrabold text-[#5454FF]">{{ substr($user->name, 0, 2) }}</span>
                                    @endif
                                </div>

                                <h2 class="text-xl font-extrabold text-gray-900">{{ $user->name }}</h2>
                                <p class="text-sm text-gray-500 mb-4">{{ $user->email }}</p>

                                <div class="flex justify-center items-center gap-2">
                                    @if($user->hasRole('organization'))
                                        <span class="px-3 py-1 rounded-lg bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider border border-orange-200">
                                            <i class="fas fa-briefcase mr-1"></i> Mitra Organisasi
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wider border border-blue-100">
                                            <i class="fas fa-user-graduate mr-1"></i> Peserta
                                        </span>
                                    @endif

                                    {{-- Badge WhatsApp Verified --}}
                                    @if($user->whatsapp_verified_at)
                                        <span class="px-2 py-1 rounded-lg bg-green-100 text-green-700 text-xs font-bold border border-green-200" title="WhatsApp Terverifikasi">
                                            <i class="fab fa-whatsapp"></i>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Kartu Kontak Cepat --}}
                        <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-6">
                            <h3 class="text-gray-900 font-bold text-sm mb-4 flex items-center gap-2">
                                <i class="fas fa-address-book text-gray-400"></i> Kontak Pengguna
                            </h3>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 flex-shrink-0">
                                        <i class="far fa-envelope"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400 font-bold uppercase">Email Utama</p>
                                        <p class="text-sm font-bold text-gray-900 break-all">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-green-50 flex items-center justify-center text-green-600 flex-shrink-0">
                                        <i class="fab fa-whatsapp"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400 font-bold uppercase">WhatsApp</p>
                                        @if($user->whatsapp)
                                            <p class="text-sm font-bold text-gray-900">{{ $user->whatsapp }}</p>
                                            <a href="https://wa.me/{{ $user->whatsapp }}" target="_blank" class="text-xs text-green-600 hover:underline font-bold">Chat Sekarang</a>
                                        @else
                                            <p class="text-sm text-gray-400 italic">Belum diisi</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- KOLOM KANAN: DETAIL INFORMASI --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Informasi Sistem & Log --}}
                        <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-8">
                            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                                <i class="fas fa-server text-[#5454FF]"></i> Data Sistem & Log
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- ID User --}}
                                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">User ID (Database)</p>
                                    <p class="text-xl font-mono font-bold text-gray-900 mt-1">#{{ $user->id }}</p>
                                </div>

                                {{-- Status Verifikasi WhatsApp --}}
                                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Status Verifikasi WhatsApp</p>
                                    @if($user->whatsapp_verified_at)
                                        <p class="text-sm font-bold text-green-600 mt-1 flex items-center gap-1">
                                            <i class="fab fa-whatsapp"></i> Terverifikasi
                                        </p>
                                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($user->whatsapp_verified_at)->format('d M Y, H:i') }}</p>
                                    @else
                                        <p class="text-sm font-bold text-red-500 mt-1 flex items-center gap-1">
                                            <i class="fas fa-times-circle"></i> Belum Verifikasi
                                        </p>
                                        <p class="text-xs text-gray-400">Nomor belum dikonfirmasi</p>
                                    @endif
                                </div>

                                {{-- Waktu Bergabung --}}
                                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Waktu Registrasi</p>
                                    <p class="text-sm font-bold text-gray-900 mt-1">{{ $user->created_at->format('d F Y') }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->created_at->format('H:i:s') }} WIB</p>
                                </div>

                                {{-- Terakhir Update --}}
                                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Pembaruan Profil Terakhir</p>
                                    <p class="text-sm font-bold text-gray-900 mt-1">{{ $user->updated_at->diffForHumans() }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->updated_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Daftar Organisasi --}}
                        <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-8">
                            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                                <i class="fas fa-building text-orange-500"></i> Keanggotaan Organisasi
                            </h3>

                            @if($user->organizations->count() > 0)
                                <div class="overflow-x-auto rounded-xl border border-gray-100">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-5 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Admin Organisasi (Pemilik)</th>
                                                <th class="px-5 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Status</th>
                                                <th class="px-5 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider text-right">Tanggal Gabung</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            @foreach($user->organizations as $org)
                                            <tr class="hover:bg-gray-50/50">
                                                <td class="px-5 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <div class="h-8 w-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                                            {{ substr($org->admin->name ?? '?', 0, 2) }}
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-bold text-gray-900">{{ $org->admin->name ?? 'Organisasi Dihapus' }}</p>
                                                            <p class="text-xs text-gray-400">{{ $org->admin->email ?? '-' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-5 py-4">
                                                    <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold bg-green-50 text-green-700 border border-green-100">
                                                        AKTIF
                                                    </span>
                                                </td>
                                                <td class="px-5 py-4 text-right">
                                                    <p class="text-sm font-medium text-gray-600">{{ $org->created_at->format('d M Y') }}</p>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-8 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                                    <i class="fas fa-folder-open text-gray-300 text-3xl mb-2"></i>
                                    <p class="text-gray-500 text-sm font-medium">User ini belum bergabung dengan organisasi manapun.</p>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>

    {{-- 3. Script SweetAlert Logic --}}
    <script>
        function confirmDelete() {
            Swal.fire({
                title: 'Hapus Pengguna?',
                text: "Data kuis dan riwayat akan hilang permanen. Tindakan ini tidak bisa dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444', // Merah Tailwind
                cancelButtonColor: '#6B7280', // Abu Tailwind
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#fff',
                customClass: {
                    popup: 'rounded-2xl shadow-xl border border-gray-100',
                    confirmButton: 'px-5 py-2.5 rounded-xl font-bold text-sm',
                    cancelButton: 'px-5 py-2.5 rounded-xl font-bold text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form hidden
                    document.getElementById('delete-form').submit();
                }
            });
        }
    </script>
@endsection
