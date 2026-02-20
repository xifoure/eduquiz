@extends('layouts.admin')

@section('content')

    <div class="flex h-screen overflow-hidden bg-[#F8F9FD]">

        {{-- KONTEN UTAMA --}}
        <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar">

            {{-- Header Mobile --}}
            <header class="md:hidden bg-white border-b border-gray-100 p-4 flex items-center justify-between sticky top-0 z-20">
                <a href="{{ route('data-pengguna.index') }}" class="text-gray-500 hover:text-gray-900">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <span class="font-bold text-gray-900">Edit Pengguna</span>
            </header>

            <main class="p-6 md:p-10 max-w-6xl mx-auto w-full">

                {{-- Navigasi & Judul --}}
                <div class="mb-8">
                    <a href="{{ route('data-pengguna.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#5454FF] transition mb-4 group">
                        <div class="h-8 w-8 rounded-full bg-white flex items-center justify-center shadow-sm group-hover:shadow-md transition">
                            <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                        </div>
                        Kembali ke Data Pengguna
                    </a>
                    <div class="flex justify-between items-end">
                        <div>
                            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Edit Data Pengguna</h1>
                            <p class="text-gray-500 text-sm mt-2">Perbarui informasi profil, kontak, dan keamanan akun.</p>
                        </div>
                    </div>
                </div>

                {{-- FORM UPDATE --}}
                <form action="{{ route('data-pengguna.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        {{-- KOLOM KIRI: FOTO & RINGKASAN (Sticky) --}}
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-8 text-center sticky top-6">

                                {{-- Preview Avatar --}}
                                <div class="relative inline-block group mb-6">
                                    <div class="h-40 w-40 rounded-full overflow-hidden border-[6px] border-[#F8F9FD] shadow-inner mx-auto bg-gray-50 relative">
                                        {{-- Placeholder Default --}}
                                        <div id="avatarPlaceholder" class="absolute inset-0 flex items-center justify-center bg-[#FFC107] text-5xl font-extrabold text-white {{ $user->avatar ? 'hidden' : '' }}">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>

                                        {{-- Image Preview --}}
                                        <img id="avatarPreview" src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}" class="h-full w-full object-cover {{ $user->avatar ? '' : 'hidden' }}">
                                    </div>

                                    {{-- Tombol Upload Floating --}}
                                    <label for="avatar" class="absolute bottom-2 right-2 h-10 w-10 bg-[#0F172A] text-white rounded-full flex items-center justify-center cursor-pointer hover:bg-[#5454FF] hover:scale-110 transition-all duration-200 shadow-lg border-2 border-white" title="Ganti Foto">
                                        <i class="fas fa-camera text-sm"></i>
                                    </label>
                                    <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*" onchange="previewImage(event)">
                                </div>

                                <h3 class="font-bold text-gray-900 text-xl">{{ $user->name }}</h3>
                                <p class="text-sm text-gray-400 mt-1">{{ $user->email }}</p>

                                {{-- Info Badge --}}
                                <div class="mt-6 border-t border-gray-50 pt-6">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status Role</span>
                                        @if($user->hasRole('organization'))
                                            <span class="px-2 py-1 rounded bg-orange-100 text-orange-700 text-[10px] font-bold uppercase border border-orange-200">Mitra Organisasi</span>
                                        @else
                                            <span class="px-2 py-1 rounded bg-blue-50 text-blue-700 text-[10px] font-bold uppercase border border-blue-100">Peserta</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">User ID</span>
                                        <span class="text-sm font-mono font-bold text-gray-700">#{{ $user->id }}</span>
                                    </div>
                                </div>

                                <p class="text-[10px] text-gray-400 mt-6 italic">
                                    *Klik ikon kamera untuk mengganti foto profil. Format: JPG, PNG (Max 2MB).
                                </p>

                            </div>
                        </div>

                        {{-- KOLOM KANAN: FORM INPUT --}}
                        <div class="lg:col-span-2 space-y-6">

                            {{-- Section 1: Data Identitas --}}
                            <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-8">
                                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-3 border-b border-gray-50 pb-4">
                                    <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-[#5454FF]">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    Informasi Pribadi
                                </h2>

                                <div class="space-y-5">
                                    {{-- 1. Input Nama Lengkap --}}
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                                                <i class="fas fa-font text-gray-400"></i>
                                            </div>
                                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full pl-12 pr-5 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-4 focus:ring-indigo-500/10 transition font-medium text-gray-900 placeholder-gray-400" style="padding-left: 50px !important;" placeholder="Masukkan nama lengkap">
                                        </div>
                                        @error('name') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- 2. Input Email --}}
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                                                <i class="far fa-envelope text-gray-400"></i>
                                            </div>
                                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full pl-12 pr-5 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-4 focus:ring-indigo-500/10 transition font-medium text-gray-900 placeholder-gray-400" style="padding-left: 50px !important;" placeholder="nama@email.com">
                                        </div>
                                        @error('email') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- 3. Input WhatsApp --}}
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                                                <i class="fab fa-whatsapp text-lg text-gray-400"></i>
                                            </div>
                                            <input type="text" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}" class="w-full pl-12 pr-5 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-4 focus:ring-indigo-500/10 transition font-medium text-gray-900 placeholder-gray-400" style="padding-left: 50px !important;" placeholder="Contoh: 08123456789">
                                        </div>
                                        <p class="text-[11px] text-gray-400 mt-1.5 ml-1">Pastikan nomor aktif dan terhubung dengan WhatsApp.</p>
                                        @error('whatsapp') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Section 2: Keamanan --}}
                            <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-8">
                                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-3 border-b border-gray-50 pb-4">
                                    <div class="h-8 w-8 rounded-lg bg-orange-50 flex items-center justify-center text-orange-500">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    Keamanan Akun
                                </h2>

                                <div class="bg-[#F8F9FD] p-5 rounded-2xl border border-gray-100 mb-6">
                                    <p class="text-sm text-gray-500 flex items-start gap-2">
                                        <i class="fas fa-info-circle text-[#5454FF] mt-0.5"></i>
                                        Kosongkan kolom password di bawah ini jika Anda tidak ingin mengubah password pengguna.
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password Baru</label>
                                        <input type="password" name="password" class="w-full px-5 py-3.5 rounded-xl bg-white border border-gray-200 focus:border-[#5454FF] focus:ring-4 focus:ring-indigo-500/10 transition font-medium" placeholder="Minimal 8 karakter">
                                        @error('password') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" class="w-full px-5 py-3.5 rounded-xl bg-white border border-gray-200 focus:border-[#5454FF] focus:ring-4 focus:ring-indigo-500/10 transition" placeholder="Ulangi password baru">
                                    </div>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex items-center justify-end gap-4 pt-4">
                                <a href="{{ route('data-pengguna.index') }}" class="px-8 py-3.5 rounded-xl font-bold text-gray-500 hover:bg-white hover:text-gray-800 border border-transparent hover:border-gray-200 transition">
                                    Batal
                                </a>
                                <button type="submit" class="bg-[#0F172A] hover:bg-[#5454FF] text-white px-10 py-3.5 rounded-xl font-bold transition shadow-lg hover:shadow-indigo-200 hover:-translate-y-0.5 flex items-center gap-2">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>

                        </div>
                    </div>
                </form>

            </main>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT: SweetAlert + Image Preview --}}
    <script>
        // 1. Logic SweetAlert untuk Notifikasi Session (Jika ada error validasi)
        document.addEventListener('DOMContentLoaded', function() {
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menyimpan!',
                    html: `
                        <ul class="text-left text-sm text-gray-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="flex items-center gap-2"><i class="fas fa-times-circle text-red-500"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonColor: '#EF4444',
                    confirmButtonText: 'Tutup',
                    background: '#fff',
                    customClass: {
                        popup: 'rounded-[20px]',
                        confirmButton: 'px-6 py-2.5 rounded-xl font-bold text-sm'
                    }
                });
            @endif
        });

        // 2. Logic Preview Gambar
        function previewImage(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatarPreview');
                    const placeholder = document.getElementById('avatarPlaceholder');

                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if(placeholder) placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
