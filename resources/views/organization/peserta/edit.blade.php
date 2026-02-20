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
        {{-- Header Mobile --}}
        <header class="md:hidden bg-white/90 backdrop-blur-sm border-b border-gray-100 p-4 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="mobileMenuBtn" class="text-gray-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <span class="font-extrabold text-gray-900 tracking-tight italic">Modifikasi Akun</span>
            </div>
        </header>

        <main class="p-6 md:p-10 max-w-6xl mx-auto w-full">
            {{-- Navigasi & Judul --}}
            <div class="mb-8">
                <a href="{{ route('organization.peserta.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#5454FF] transition mb-4 group">
                    <div class="h-8 w-8 rounded-full bg-white flex items-center justify-center shadow-sm group-hover:shadow-md transition">
                        <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    </div>
                    Kembali ke Database Peserta
                </a>
                <div class="flex justify-between items-end">
                    <div>
                        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Edit Data Peserta</h1>
                        <p class="text-gray-500 text-sm mt-2 font-medium">Perbarui informasi anggota secara sinkron dengan sistem database EduQuiz.</p>
                    </div>
                </div>
            </div>

            {{-- FORM UPDATE --}}
            <form id="editPesertaForm" action="{{ route('organization.peserta.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- KOLOM KIRI: AVATAR & INFO STATIS --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 p-8 text-center sticky top-6">
                            {{-- Preview Avatar --}}
                            <div class="relative inline-block mb-6 group">
                                <div class="h-44 w-44 rounded-[2.5rem] overflow-hidden border-[6px] border-[#F8F9FD] shadow-inner mx-auto bg-gray-50 relative transition-transform duration-500 group-hover:scale-[1.02]">
                                    @if($user->avatar)
                                        <img id="avatarPreview" src="{{ asset('storage/' . $user->avatar) }}" class="h-full w-full object-cover">
                                    @else
                                        <div id="avatarPlaceholder" class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#5454FF] to-[#8080FF] text-5xl font-black text-white uppercase">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <img id="avatarPreview" src="" class="h-full w-full object-cover hidden">
                                    @endif
                                </div>
                                <label for="avatar" class="absolute -bottom-2 -right-2 h-12 w-12 bg-[#0F172A] text-white rounded-2xl flex items-center justify-center cursor-pointer hover:bg-[#5454FF] transition-all shadow-xl border-4 border-white">
                                    <i class="fas fa-camera"></i>
                                </label>
                                <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*" onchange="previewImage(event)">
                            </div>

                            <h3 class="font-black text-gray-900 text-xl leading-tight mb-1">{{ $user->name }}</h3>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-6 italic">ID Peserta: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>

                            <div class="space-y-3 pt-6 border-t border-gray-50">
                                <div class="flex items-center justify-between text-left p-3 rounded-2xl bg-gray-50 border border-transparent hover:border-gray-100 transition-all">
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Status Verifikasi</span>
                                    @if($user->whatsapp_verified_at)
                                        <span class="text-[10px] font-black text-green-600 bg-green-50 px-2.5 py-1 rounded-lg uppercase border border-green-100 italic">Terverifikasi</span>
                                    @else
                                        <span class="text-[10px] font-black text-orange-600 bg-orange-50 px-2.5 py-1 rounded-lg uppercase border border-orange-100 italic">Belum Verif</span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between text-left p-3 rounded-2xl bg-gray-50">
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Join Sejak</span>
                                    <span class="text-[10px] font-black text-gray-600 uppercase">{{ $user->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: INPUT FORM --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Section 1: Data Utama --}}
                        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 p-8">
                            <h2 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-3 border-b border-gray-50 pb-4">
                                <div class="h-9 w-9 rounded-xl bg-indigo-50 flex items-center justify-center text-[#5454FF] shadow-sm"><i class="fas fa-id-card"></i></div>
                                Informasi Identitas & Kontak
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                                    <div class="relative group">
                                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-[#5454FF] transition-colors"><i class="fas fa-user"></i></span>
                                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full pl-11 pr-5 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:border-[#5454FF] focus:ring-4 focus:ring-indigo-500/5 transition font-bold text-gray-900 placeholder-gray-300">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                                    <div class="relative group">
                                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-[#5454FF] transition-colors"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full pl-11 pr-5 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:border-[#5454FF] focus:ring-4 focus:ring-indigo-500/5 transition font-bold text-gray-900 placeholder-gray-300">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Nomor WhatsApp</label>
                                    <div class="relative group">
                                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-green-500 transition-colors"><i class="fab fa-whatsapp text-lg"></i></span>
                                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}" class="w-full pl-11 pr-5 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:border-green-500 focus:ring-4 focus:ring-green-500/5 transition font-bold text-gray-900 placeholder-gray-300">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Keamanan --}}
                        <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 p-8">
                            <h2 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-3 border-b border-gray-50 pb-4">
                                <div class="h-9 w-9 rounded-xl bg-orange-50 flex items-center justify-center text-orange-500 shadow-sm"><i class="fas fa-shield-alt"></i></div>
                                Otoritas Keamanan Akun
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2 p-4 bg-blue-50/50 rounded-2xl border border-blue-100">
                                    <p class="text-xs text-blue-700 font-bold flex items-start gap-2">
                                        <i class="fas fa-info-circle mt-0.5"></i>
                                        Kosongkan password jika tidak ingin mengubahnya. Password akan tersinkron otomatis ke login peserta.
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Password Baru</label>
                                    <div class="relative group">
                                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-orange-500 transition-colors"><i class="fas fa-key"></i></span>
                                        <input type="password" name="password" class="w-full pl-11 pr-5 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/5 transition font-bold text-gray-900">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi Password</label>
                                    <div class="relative group">
                                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-orange-500 transition-colors"><i class="fas fa-check-double"></i></span>
                                        <input type="password" name="password_confirmation" class="w-full pl-11 pr-5 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/5 transition">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex items-center justify-end gap-4 pt-4">
                            <a href="{{ route('organization.peserta.index') }}" class="px-8 py-4 rounded-2xl font-black text-sm text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all">Batal</a>
                            <button type="submit" class="bg-[#0F172A] hover:bg-[#5454FF] text-white px-12 py-4 rounded-2xl font-black text-sm transition-all shadow-xl shadow-indigo-100 hover:-translate-y-1 flex items-center gap-3 active:scale-95">
                                <i class="fas fa-sync-alt"></i> Sinkronisasi Data Database
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </main>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('editPesertaForm');

            // 1. Animasi Loading saat Submit
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Sedang Sinkronisasi...',
                        text: 'Mohon tunggu, data sedang diperbarui ke server EduQuiz.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        background: '#ffffff',
                        customClass: { popup: 'rounded-[30px]' },
                        didOpen: () => { Swal.showLoading(); }
                    });
                    setTimeout(() => { form.submit(); }, 600);
                });
            }

            // 2. Notifikasi Sukses dengan Animate.css
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sinkronisasi Berhasil',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-[30px] border border-gray-100 shadow-2xl',
                        title: 'text-gray-900 font-black',
                        htmlContainer: 'text-gray-600 font-medium'
                    },
                    showClass: { popup: 'animate__animated animate__fadeInUp' },
                    hideClass: { popup: 'animate__animated animate__fadeOutDown' }
                });
            @endif
        });

        // Preview Image Logic
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('avatarPreview');
                const placeholder = document.getElementById('avatarPlaceholder');
                output.src = reader.result;
                output.classList.remove('hidden');
                if(placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        // Sidebar Mobile Logic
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
    </script>
@endpush
