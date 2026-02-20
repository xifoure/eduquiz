<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil - EduQuiz</title>

    {{-- FONTS --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- VITE ASSETS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .transition-all-300 { transition: all 0.3s ease-in-out; }

        /* Agar Font SweetAlert seragam dengan website */
        div:where(.swal2-container) div:where(.swal2-popup) {
            font-family: 'Inter', sans-serif !important;
            border-radius: 24px !important;
        }
    </style>
</head>
<body class="bg-[#F8F9FD] text-gray-800 font-sans antialiased">

    {{-- LOGIKA NAVIGASI --}}
    @php
        $user = Auth::user();
        $dashboardRoute = url('/');
        if ($user->hasRole('admin')) {
            $dashboardRoute = route('dashboard');
        } elseif ($user->hasRole('organization')) {
            $dashboardRoute = Route::has('dashboard.organization') ? route('dashboard.organization') : route('dashboard');
        } elseif ($user->hasRole('user')) {
            $dashboardRoute = route('dashboard.user');
        }
        // Cek data organisasi user saat ini (HANYA JIKA DIA STUDENT)
        $currentOrg = null;
        if($user->hasRole('user')) {
            $currentOrg = \App\Models\Organization::with('admin')->where('user_id', $user->id)->first();
        }
    @endphp

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-100 px-6 py-4 sticky top-0 z-20 shadow-sm">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-eduquiz.png') }}" alt="Logo" class="h-10 w-auto">
                <span class="text-xl font-extrabold text-gray-900 tracking-tight">EduQuiz</span>
            </div>
            <a href="{{ $dashboardRoute }}" class="text-sm font-bold text-gray-500 hover:text-[#0F172A] transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="max-w-4xl mx-auto px-6 py-10 relative">

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pengaturan Akun</h1>
            <p class="text-gray-500 mt-2">Kelola informasi profil, foto, dan keamanan akun Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- === KOLOM KIRI: FOTO PROFIL === --}}
            <div class="md:col-span-1 space-y-6">
                <div class="bg-white p-6 rounded-[24px] shadow-sm border border-gray-100 text-center relative overflow-hidden">

                    <div class="relative inline-block group">
                        {{-- Lingkaran Foto --}}
                        <div onclick="document.getElementById('avatarInput').click()" class="h-32 w-32 rounded-full bg-gradient-to-br from-yellow-400 to-[#FFC107] flex items-center justify-center text-gray-900 font-bold text-4xl shadow-lg border-4 border-white mx-auto overflow-hidden relative transition-transform transform group-hover:scale-105 cursor-pointer">
                            {{-- Gambar Preview --}}
                            <img id="profileImagePreview"
                                 src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}"
                                 class="h-full w-full object-cover {{ $user->avatar ? '' : 'hidden' }}">

                            {{-- Inisial (Jika tidak ada gambar) --}}
                            <span id="profileInitials" class="{{ $user->avatar ? 'hidden' : '' }}">
                                {{ substr($user->name, 0, 2) }}
                            </span>

                            {{-- Overlay Hover --}}
                            <div class="absolute inset-0 bg-black bg-opacity-30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                                <i class="fas fa-camera text-white text-2xl"></i>
                            </div>
                        </div>

                        {{-- Tombol Kamera Kecil --}}
                        <div onclick="document.getElementById('avatarInput').click()" class="absolute bottom-1 right-1 bg-gray-900 text-white p-2 rounded-full shadow-md h-9 w-9 flex items-center justify-center border-2 border-white z-20 cursor-pointer hover:bg-gray-700 transition" title="Ganti Foto">
                            <i class="fas fa-camera text-xs"></i>
                        </div>

                        {{-- Tombol Hapus Foto --}}
                        @if($user->avatar)
                            <form id="deleteAvatarForm" action="{{ route('profile.avatar.destroy') }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDeleteAvatar()" class="absolute bottom-1 left-1 bg-red-500 text-white p-2 rounded-full shadow-md h-9 w-9 flex items-center justify-center border-2 border-white z-20 cursor-pointer hover:bg-red-600 transition" title="Hapus Foto">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        @endif
                    </div>

                    <h3 class="mt-5 font-bold text-xl text-gray-900">{{ $user->name }}</h3>
                    <div class="inline-block mt-1 px-3 py-1 bg-gray-100 rounded-full">
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">{{ $user->email }}</p>
                    </div>
                </div>

                {{-- Menu Sidebar (Navigasi Halaman) --}}
                <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden hidden md:block sticky top-24">
                    <a href="#profile-section" class="flex items-center px-6 py-4 text-sm font-bold text-gray-900 bg-yellow-50 border-l-4 border-[#FFC107]">
                        <i class="fas fa-user w-6 text-center mr-2"></i> Informasi Umum
                    </a>
                    <a href="#password-section" class="flex items-center px-6 py-4 text-sm font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-900 transition">
                        <i class="fas fa-lock w-6 text-center mr-2"></i> Ganti Password
                    </a>
                    {{-- [BARU] Menu Organisasi (Hanya jika user punya organisasi) --}}
                    @if($user->hasRole('user') && $currentOrg)
                        <a href="#organization-section" class="flex items-center px-6 py-4 text-sm font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-900 transition">
                            <i class="fas fa-users w-6 text-center mr-2"></i> Organisasi
                        </a>
                    @endif
                    <a href="#delete-section" class="flex items-center px-6 py-4 text-sm font-bold text-red-500 hover:bg-red-50 hover:text-red-700 transition">
                        <i class="fas fa-trash-alt w-6 text-center mr-2"></i> Hapus Akun
                    </a>
                </div>
            </div>

            {{-- === KOLOM KANAN: FORMULIR === --}}
            <div class="md:col-span-2 space-y-8">

                {{-- 1. FORM UPDATE PROFIL --}}
                <div id="profile-section" class="bg-white p-8 rounded-[24px] shadow-sm border border-gray-100 relative">
                    <div class="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold text-gray-900">Informasi Profil</h2>
                        <div class="h-10 w-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="fas fa-user-edit"></i>
                        </div>
                    </div>

                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf @method('patch')

                        {{-- Input File Tersembunyi --}}
                        <input type="file" id="avatarInput" name="avatar" class="hidden" accept="image/*">

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-4 focus:ring-yellow-500/10 transition-all outline-none" required>
                                @error('name') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-4 focus:ring-yellow-500/10 transition-all outline-none" required>
                                @error('email') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-4 flex items-center justify-between border-t border-gray-100 mt-2">
                            <p class="text-xs text-gray-400 italic" id="fileNameDisplay">
                                <i class="fas fa-info-circle mr-1"></i> Klik foto profil untuk mengganti.
                            </p>
                            <button type="submit" class="bg-[#0F172A] text-white px-8 py-3 rounded-xl font-bold hover:bg-gray-800 transition-all shadow-lg hover:shadow-xl text-sm transform hover:-translate-y-0.5">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- 2. FORM GANTI PASSWORD --}}
                <div id="password-section" class="bg-white p-8 rounded-[24px] shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold text-gray-900">Keamanan Akun</h2>
                        <div class="h-10 w-10 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                    </div>

                    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                        @csrf @method('put')
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Password Saat Ini</label>
                            <input type="password" name="current_password" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-4 focus:ring-yellow-500/10 transition-all outline-none" placeholder="Masukkan password lama">
                            @error('current_password') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-4 focus:ring-yellow-500/10 transition-all outline-none" placeholder="Minimal 8 karakter">
                                @error('password') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#FFC107] focus:ring-4 focus:ring-yellow-500/10 transition-all outline-none" placeholder="Ulangi password baru">
                            </div>
                        </div>
                        <div class="pt-4 flex justify-end border-t border-gray-100 mt-2">
                            <button type="submit" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all text-sm">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

                {{-- [BARU] 3. FORM KELUAR ORGANISASI --}}
                @if($user->hasRole('user') && $currentOrg)
                <div id="organization-section" class="bg-white p-8 rounded-[24px] shadow-sm border border-orange-100 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-orange-400"></div>

                    <div class="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold text-gray-900">Keanggotaan Organisasi</h2>
                        <div class="h-10 w-10 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 bg-orange-50 p-4 rounded-xl mb-6 border border-orange-100">
                        <div class="h-12 w-12 bg-white rounded-lg flex items-center justify-center text-xl font-bold text-gray-700 shadow-sm">
                            {{ substr($currentOrg->admin->name ?? 'O', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs text-orange-600 font-bold uppercase tracking-wider">Terdaftar di Kelas</p>
                            <h3 class="text-lg font-bold text-gray-900">{{ $currentOrg->admin->name ?? 'Organisasi' }}</h3>
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $currentOrg->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $currentOrg->status }}
                            </span>
                        </div>
                    </div>

                    <p class="text-sm text-gray-500 mb-6 leading-relaxed">
                        Anda saat ini terdaftar sebagai anggota. Jika Anda keluar, Anda akan kehilangan akses ke kuis dan materi dari organisasi ini.
                    </p>

                    <button type="button" onclick="openLeaveOrgModal()" class="text-orange-600 bg-white border-2 border-orange-100 hover:bg-orange-50 hover:border-orange-200 px-6 py-3 rounded-xl font-bold transition-all text-sm flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i> Keluar dari Organisasi
                    </button>
                </div>
                @endif

                {{-- 3. FORM HAPUS AKUN --}}
                <div id="delete-section" class="bg-white p-8 rounded-[24px] shadow-sm border border-red-100">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-red-600">Hapus Akun</h2>
                        <div class="h-10 w-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-xl">
                        <p class="text-sm text-red-700 font-medium leading-relaxed">
                            <span class="font-bold">Peringatan:</span> Tindakan ini bersifat permanen. Data profil, riwayat kuis, dan badge Anda akan dihapus selamanya dari sistem EduQuiz.
                        </p>
                    </div>
                    <button type="button" onclick="openDeleteModal()" class="text-red-600 bg-white border-2 border-red-100 hover:bg-red-50 hover:border-red-200 px-6 py-3 rounded-xl font-bold transition-all text-sm flex items-center gap-2">
                        <i class="fas fa-trash-alt"></i> Saya ingin menghapus akun
                    </button>
                </div>
            </div>
        </div>
    </main>

    {{-- MODAL HAPUS AKUN --}}
    <div id="deleteModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-[24px] shadow-2xl w-full max-w-md p-8 transform scale-95 transition-transform duration-300 relative border border-gray-100">
            <div class="text-center mb-6">
                <div class="h-16 w-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-trash-alt text-2xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Konfirmasi Penghapusan</h2>
                <p class="text-gray-500 text-sm mt-2">Masukkan password Anda untuk mengonfirmasi.</p>
            </div>
            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf @method('delete')
                <div>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-red-500 focus:ring-4 focus:ring-red-500/10 transition-all outline-none text-center" placeholder="Password Anda" required>
                    {{-- Error akan dihandle oleh SweetAlert --}}
                </div>
                <div class="flex gap-3 justify-center pt-4">
                    <button type="button" onclick="closeDeleteModal()" class="px-6 py-3 rounded-xl text-gray-600 font-bold hover:bg-gray-100 transition w-full">Batal</button>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 hover:shadow-lg transition w-full shadow-red-500/30">Hapus Permanen</button>
                </div>
            </form>
        </div>
    </div>

    {{-- [BARU] MODAL KELUAR ORGANISASI --}}
    @if($user->hasRole('user'))
    <div id="leaveOrgModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-[24px] shadow-2xl w-full max-w-md p-8 transform scale-95 transition-transform duration-300 relative border border-gray-100">
            <div class="text-center mb-6">
                <div class="h-16 w-16 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mx-auto mb-4"><i class="fas fa-door-open text-2xl"></i></div>
                <h2 class="text-xl font-bold text-gray-900">Keluar Organisasi?</h2>
                <p class="text-gray-500 text-sm mt-2">Konfirmasi password untuk keluar dari <b>{{ $currentOrg->admin->name ?? 'Organisasi' }}</b>.</p>
            </div>
            <form method="post" action="{{ route('profile.organization.leave') }}" class="space-y-4">
                @csrf @method('delete')
                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 transition-all outline-none text-center" placeholder="Password Anda" required>
                <div class="flex gap-3 justify-center pt-4">
                    <button type="button" onclick="closeLeaveOrgModal()" class="px-6 py-3 rounded-xl text-gray-600 font-bold hover:bg-gray-100 transition w-full">Batal</button>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-orange-600 text-white font-bold hover:bg-orange-700 hover:shadow-lg transition w-full shadow-orange-500/30">Ya, Keluar</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- SCRIPT JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. NOTIFIKASI SUKSES (SWEETALERT) ---
            @if (session('status') === 'profile-updated')
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Profil Anda telah berhasil diperbarui.',
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true,
                });
            @endif

            @if (session('status') === 'password-updated')
                Swal.fire({
                    icon: 'success',
                    title: 'Aman Terkendali!',
                    text: 'Password Anda berhasil diubah.',
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true,
                });
            @endif

            @if (session('status') === 'avatar-deleted')
                Swal.fire({
                    icon: 'info',
                    title: 'Foto Dihapus',
                    text: 'Foto profil Anda telah dihapus.',
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true,
                });
            @endif
            @if (session('status') === 'organization-left')
                Swal.fire({ icon: 'success', title: 'Berhasil Keluar', text: 'Anda telah keluar dari organisasi.',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true }).then(() => { window.location.reload(); });
            @endif
            @if ($errors->userDeletion->any())
                Swal.fire({ icon: 'error',
                title: 'Gagal',
                text: '{{ $errors->userDeletion->first("password") }}',
                confirmButtonColor: '#EF4444' }).then(() => { openDeleteModal(); });
            @endif
            @if ($errors->userLeaveOrg->any())
                Swal.fire({ icon: 'error', title: 'Gagal',
                text: '{{ $errors->userLeaveOrg->first("password") }}',
                confirmButtonColor: '#F97316' }).then(() => { openLeaveOrgModal(); });
            @endif

            // --- 2. NOTIFIKASI ERROR HAPUS AKUN ---
            @if ($errors->userDeletion->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menghapus',
                    text: '{{ $errors->userDeletion->first("password") }}',
                    confirmButtonColor: '#EF4444',
                }).then(() => {
                    openDeleteModal(); // Buka modal lagi otomatis
                });
            @endif
        });

        // --- 3. KONFIGURASI VALIDASI FILE ---
        const MAX_SIZE_MB = 2; // Batas Maksimal (2MB)
        const MAX_SIZE_BYTES = MAX_SIZE_MB * 1024 * 1024;

        const avatarInput = document.getElementById('avatarInput');
        const previewImage = document.getElementById('profileImagePreview');
        const profileInitials = document.getElementById('profileInitials');
        const fileNameDisplay = document.getElementById('fileNameDisplay');

        // Event Listener: Saat user memilih file
        avatarInput.addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file) {
                // A. CEK UKURAN FILE ( > 2MB ? )
                if (file.size > MAX_SIZE_BYTES) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar!',
                        html: `Ukuran file Anda <b>${(file.size / (1024*1024)).toFixed(2)} MB</b>.<br>Maksimal ukuran yang diizinkan adalah <b>${MAX_SIZE_MB} MB</b>.`,
                        confirmButtonColor: '#EF4444',
                        confirmButtonText: 'Ganti File'
                    });

                    // Reset Input (Buang file dari memori)
                    this.value = '';

                    // Reset Teks Info
                    fileNameDisplay.innerHTML = '<i class="fas fa-info-circle mr-1"></i> Klik foto profil untuk mengganti.';
                    fileNameDisplay.classList.remove('text-gray-900');
                    fileNameDisplay.classList.add('text-gray-400', 'italic');

                    return; // Stop proses
                }

                // B. JIKA UKURAN AMAN, LANJUT PREVIEW
                fileNameDisplay.innerHTML = `<i class="fas fa-check-circle text-green-500"></i> Terpilih: <b>${file.name}</b>`;
                fileNameDisplay.classList.add('text-gray-900');
                fileNameDisplay.classList.remove('text-gray-400', 'italic');

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewImage.classList.remove('hidden');
                    if (profileInitials) profileInitials.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // --- 4. FUNGSI KONFIRMASI HAPUS FOTO ---
        function confirmDeleteAvatar() {
            Swal.fire({
                title: 'Hapus Foto Profil?',
                text: "Foto akan kembali ke inisial nama Anda.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#9CA3AF',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteAvatarForm').submit();
                }
            });
        }

        // --- 5. FUNGSI MODAL HAPUS AKUN ---
        const deleteModal = document.getElementById('deleteModal');
        const modalContent = deleteModal.querySelector('div');

        function openDeleteModal() {
            deleteModal.classList.remove('hidden'); deleteModal.classList.add('flex');
            setTimeout(() => { deleteModal.classList.remove('opacity-0'); modalContent.classList.remove('scale-95'); modalContent.classList.add('scale-100'); }, 10);
        }
        function closeDeleteModal() {
            deleteModal.classList.add('opacity-0'); modalContent.classList.remove('scale-100'); modalContent.classList.add('scale-95');
            setTimeout(() => { deleteModal.classList.remove('flex'); deleteModal.classList.add('hidden'); }, 300);
        }
        deleteModal.addEventListener('click', function(e) { if (e.target === deleteModal) closeDeleteModal(); });

        // Modal Keluar Organisasi (Hanya ada jika User)
        const leaveOrgModal = document.getElementById('leaveOrgModal');
        if(leaveOrgModal) {
            const leaveOrgContent = leaveOrgModal.querySelector('div');
            function openLeaveOrgModal() { leaveOrgModal.classList.remove('hidden'); leaveOrgModal.classList.add('flex'); setTimeout(() => { leaveOrgModal.classList.remove('opacity-0'); leaveOrgContent.classList.remove('scale-95'); leaveOrgContent.classList.add('scale-100'); }, 10); }
            function closeLeaveOrgModal() { leaveOrgModal.classList.add('opacity-0'); leaveOrgContent.classList.remove('scale-100'); leaveOrgContent.classList.add('scale-95'); setTimeout(() => { leaveOrgModal.classList.remove('flex'); leaveOrgModal.classList.add('hidden'); }, 300); }
            window.openLeaveOrgModal = openLeaveOrgModal; // Expose global
            window.closeLeaveOrgModal = closeLeaveOrgModal; // Expose global
            leaveOrgModal.addEventListener('click', function(e) { if (e.target === leaveOrgModal) closeLeaveOrgModal(); });
        }
    </script>
</body>
</html>
