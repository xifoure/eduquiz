@extends('layouts.organization')

@section('content')
    <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative bg-[#F8F9FD]">

        <header class="w-full py-6 px-6 md:px-10 flex items-center justify-between bg-[#F8F9FD] sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <h2 class="text-xl md:text-2xl font-bold italic text-gray-900 tracking-tight">Kelola Admin Organisasi</h2>
            </div>

            <div class="relative">
                <button id="profileButton" class="flex items-center gap-3 cursor-pointer hover:bg-white p-2 rounded-xl transition-all border border-transparent hover:border-gray-100 hover:shadow-sm group focus:outline-none">
                    <div class="text-right hidden sm:block leading-tight">
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 font-medium truncate max-w-[150px]">{{ Auth::user()->email }}</p>
                    </div>

                    <div class="h-10 w-10 rounded-full bg-[#5454FF] flex items-center justify-center text-white font-bold border-2 border-white shadow-sm overflow-hidden relative">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>

                    <i id="profileChevron" class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300 group-hover:text-gray-600"></i>
                </button>

                <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 z-50 overflow-hidden transform transition-all duration-200 origin-top-right ring-1 ring-black ring-opacity-5">
                    <div class="px-4 py-3 border-b border-gray-50 bg-gray-50">
                        <p class="text-xs text-gray-500 uppercase tracking-wider font-bold mb-1">Akun Organisasi</p>
                        <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-cog w-4 mr-2"></i> Pengaturan Profil
                    </a>
                    <div class="border-t border-gray-50"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fas fa-sign-out-alt w-4 mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="px-6 md:px-10 pb-12">
            {{-- Notifikasi Error Validasi --}}
            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm">
                    <ul class="list-disc list-inside text-sm font-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Admin & Staf</h1>
                    <p class="text-gray-500 mt-2 text-sm">Kelola rekan admin yang membantu mengurus organisasi ini.</p>
                </div>
                <button onclick="openModal()" class="bg-[#5454FF] hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all flex items-center gap-2 group hover:-translate-y-0.5">
                    <div class="bg-white/20 p-1 rounded-full group-hover:bg-white/30 transition"><i class="fas fa-plus text-xs"></i></div>
                    <span>Tambah Admin</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-5 rounded-[20px] shadow-sm border border-gray-100 flex items-center gap-4">
                    <div class="h-12 w-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl"><i class="fas fa-user-shield"></i></div>
                    <div><p class="text-xs text-gray-400 font-bold uppercase">Total Admin</p><p class="text-2xl font-extrabold text-gray-900">{{ $admins->count() }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase text-gray-400 font-extrabold tracking-wider">
                                <th class="px-8 py-5">Nama Admin</th>
                                <th class="px-6 py-5">Kontak</th>
                                <th class="px-6 py-5">Peran & Status</th>
                                <th class="px-6 py-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($admins as $admin)
                            @php
                                $isOnline = Cache::has('user-is-online-' . $admin->id);
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition duration-150 group">
                                <td class="px-8 py-5 align-middle">
                                    <div class="flex items-center gap-4">
                                        <div class="relative">
                                            <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center font-bold text-purple-600 border border-white shadow-sm">
                                                {{ substr($admin->name, 0, 2) }}
                                            </div>

                                            @if($isOnline)
                                                <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 ring-2 ring-white" title="Sedang Online"></span>
                                                <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 animate-ping opacity-75"></span>
                                            @else
                                                <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-gray-400 ring-2 ring-white" title="Offline"></span>
                                            @endif
                                        </div>

                                        <div>
                                            <p class="font-bold text-gray-900">{{ $admin->name }}</p>
                                            <p class="text-xs text-gray-400">Bergabung {{ $admin->created_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    <div class="flex items-center gap-2 text-sm font-medium text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg w-fit">
                                        <i class="far fa-envelope text-gray-400"></i>{{ $admin->email }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    <div class="flex flex-col gap-1">
                                        <div>
                                            @if($admin->id == $mainOrgId)
                                                <span class="inline-flex items-center bg-blue-100 text-blue-700 border border-blue-200 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide">
                                                    <i class="fas fa-crown mr-1.5 text-xs"></i> Owner
                                                </span>
                                            @else
                                                <span class="inline-flex items-center bg-purple-50 text-purple-700 border border-purple-100 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide">
                                                    Co-Admin
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[10px] font-bold {{ $isOnline ? 'text-green-600' : 'text-gray-400' }}">
                                            {{ $isOnline ? '● Sedang Online' : '○ Offline' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-middle">
                                    <div class="flex items-center justify-end h-full">
                                        @if($admin->id != $mainOrgId && $admin->id != Auth::id())
                                            <form id="delete-form-{{ $admin->id }}" action="{{ route('org-admins.destroy', $admin->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" onclick="confirmDelete('{{ $admin->id }}', '{{ $admin->name }}')" class="h-10 w-10 rounded-xl flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all border border-transparent hover:border-red-100 group-hover:bg-white group-hover:shadow-sm" title="Hapus Akses">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @elseif($admin->id == Auth::id())
                                            <span class="text-xs font-bold text-gray-300 italic px-2">Akun Saya</span>
                                        @else
                                            <span class="text-xs font-bold text-blue-300 italic px-2">Utama</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-400">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-user-slash text-3xl mb-2 text-gray-300"></i>
                                        <span>Belum ada admin tambahan.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    {{-- MODAL TAMBAH ADMIN --}}
    <div id="addAdminModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300 backdrop-blur-sm">
        <div class="bg-white rounded-[32px] shadow-2xl w-full max-w-lg p-8 transform scale-95 transition-transform duration-300 relative border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900">Tambah Admin</h2>
                    <p class="text-gray-500 text-sm mt-1">Berikan akses pengelolaan organisasi.</p>
                </div>
                <button onclick="closeModal()" class="h-10 w-10 rounded-full bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-500 transition"><i class="fas fa-times"></i></button>
            </div>

            <form action="{{ route('org-admins.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-0 transition-all font-medium" placeholder="Nama Admin">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-0 transition-all font-medium" placeholder="email@contoh.com">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">WhatsApp</label>
                        <input type="text" name="whatsapp" required class="w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-0 transition-all font-medium" placeholder="0812...">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Alamat</label>
                        <input type="text" name="address" required class="w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-0 transition-all font-medium" placeholder="Kota...">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-0 transition-all font-medium" placeholder="••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-[#5454FF] focus:ring-0 transition-all font-medium" placeholder="••••••">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-[#5454FF] hover:bg-indigo-700 text-white py-4 rounded-xl font-bold shadow-lg transition-transform hover:scale-[1.01] flex justify-center items-center gap-2">
                        <span>Simpan Admin</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- SWEETALERT SESSION HANDLER ---
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true,
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                });
            @endif

            // Modal Logic
            const modal = document.getElementById('addAdminModal');
            const modalContent = modal.querySelector('div');
            window.openModal = function() {
                modal.classList.remove('hidden'); modal.classList.add('flex');
                setTimeout(() => { modal.classList.remove('opacity-0'); modalContent.classList.remove('scale-95'); modalContent.classList.add('scale-100'); }, 10);
            };
            window.closeModal = function() {
                modal.classList.add('opacity-0'); modalContent.classList.remove('scale-100'); modalContent.classList.add('scale-95');
                setTimeout(() => { modal.classList.remove('flex'); modal.classList.add('hidden'); }, 300);
            };

            // --- DROP DOWN INTERAKTIF ---
            const profileButton = document.getElementById('profileButton');
            const profileDropdown = document.getElementById('profileDropdown');
            const profileChevron = document.getElementById('profileChevron');

            if(profileButton && profileDropdown) {
                profileButton.addEventListener('click', function (e) {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('hidden');
                    if (profileChevron) {
                        profileChevron.classList.toggle('rotate-180');
                    }
                });

                document.addEventListener('click', function (e) {
                    if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.add('hidden');
                        if (profileChevron) {
                            profileChevron.classList.remove('rotate-180');
                        }
                    }
                });
            }

            // Sidebar & Overlay Logic
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');
            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                mobileOverlay.classList.toggle('hidden');
                mobileOverlay.classList.toggle('opacity-0');
            }
            if(mobileMenuBtn) mobileMenuBtn.addEventListener('click', toggleSidebar);
            if(mobileOverlay) mobileOverlay.addEventListener('click', toggleSidebar);
        });

        // --- SWEETALERT CONFIRM DELETE ---
        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Akses admin untuk " + name + " akan dicabut permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', // Red-500
                cancelButtonColor: '#6b7280',  // Gray-500
                confirmButtonText: 'Ya, Cabut Akses!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                borderRadius: '1.5rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endpush
