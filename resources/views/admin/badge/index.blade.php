@extends('layouts.admin')

@section('content')

    {{-- 1. LAYOUT CONTAINER --}}
    <div class="flex h-screen overflow-hidden bg-[#F3F4F6]">

       

        {{-- Konten Utama --}}
        <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">

            {{-- Header Mobile --}}
            <header class="md:hidden bg-white/80 backdrop-blur-md border-b border-gray-200 p-4 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button id="mobileMenuBtn" class="text-gray-600 hover:text-[#5454FF] transition-colors focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <span class="font-extrabold text-gray-800 text-lg">Master Badge</span>
                </div>
            </header>

            {{-- Area Konten --}}
            <main class="p-6 lg:p-10 max-w-7xl mx-auto w-full">

                {{-- HEADLINE --}}
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                    <div>
                        <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">
                            Master Badge <span class="text-3xl align-top">✨</span>
                        </h1>
                        <p class="text-gray-500 font-medium text-base max-w-xl leading-relaxed">
                            Atur tingkatan level (rank) dengan variasi warna dan icon yang lebih menarik.
                        </p>
                    </div>
                    <button onclick="openCreateModal()" class="px-6 py-4 rounded-2xl bg-[#0F172A] text-white font-bold text-sm shadow-lg shadow-gray-200 hover:bg-[#1e293b] hover:-translate-y-1 transition-all duration-300 flex items-center gap-3">
                        <i class="fas fa-plus"></i> <span>Tambah Badge</span>
                    </button>
                </div>

                {{-- GRID BADGE --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @forelse($badges as $badge)
                        @php
                            // MAPPING WARNA (PHP)
                            $theme = match($badge->category) {
                                'Yellow' => ['bg'=>'bg-gradient-to-br from-amber-50 to-white', 'border'=>'border-amber-100', 'icon'=>'bg-gradient-to-br from-amber-400 to-orange-500', 'text'=>'text-amber-700'],
                                'Blue'   => ['bg'=>'bg-gradient-to-br from-blue-50 to-white', 'border'=>'border-blue-100', 'icon'=>'bg-gradient-to-br from-blue-400 to-indigo-600', 'text'=>'text-blue-700'],
                                'Green'  => ['bg'=>'bg-gradient-to-br from-emerald-50 to-white', 'border'=>'border-emerald-100', 'icon'=>'bg-gradient-to-br from-emerald-400 to-teal-500', 'text'=>'text-emerald-700'],
                                'Teal'   => ['bg'=>'bg-gradient-to-br from-cyan-50 to-white', 'border'=>'border-cyan-100', 'icon'=>'bg-gradient-to-br from-cyan-400 to-blue-500', 'text'=>'text-cyan-700'],
                                'Red'    => ['bg'=>'bg-gradient-to-br from-rose-50 to-white', 'border'=>'border-rose-100', 'icon'=>'bg-gradient-to-br from-rose-400 to-red-600', 'text'=>'text-rose-700'],
                                'Pink'   => ['bg'=>'bg-gradient-to-br from-fuchsia-50 to-white', 'border'=>'border-pink-100', 'icon'=>'bg-gradient-to-br from-fuchsia-400 to-pink-600', 'text'=>'text-pink-700'],
                                'Purple' => ['bg'=>'bg-gradient-to-br from-purple-50 to-white', 'border'=>'border-purple-100', 'icon'=>'bg-gradient-to-br from-purple-400 to-violet-600', 'text'=>'text-purple-700'],
                                'Indigo' => ['bg'=>'bg-gradient-to-br from-indigo-50 to-white', 'border'=>'border-indigo-100', 'icon'=>'bg-gradient-to-br from-indigo-400 to-blue-700', 'text'=>'text-indigo-700'],
                                'Orange' => ['bg'=>'bg-gradient-to-br from-orange-50 to-white', 'border'=>'border-orange-100', 'icon'=>'bg-gradient-to-br from-orange-400 to-red-500', 'text'=>'text-orange-700'],
                                'Lime'   => ['bg'=>'bg-gradient-to-br from-lime-50 to-white', 'border'=>'border-lime-100', 'icon'=>'bg-gradient-to-br from-lime-400 to-green-600', 'text'=>'text-lime-700'],
                                'Slate'  => ['bg'=>'bg-gradient-to-br from-slate-50 to-white', 'border'=>'border-slate-200', 'icon'=>'bg-gradient-to-br from-slate-600 to-gray-800', 'text'=>'text-slate-700'],
                                default  => ['bg'=>'bg-gradient-to-br from-gray-50 to-white', 'border'=>'border-gray-200', 'icon'=>'bg-gradient-to-br from-gray-400 to-gray-600', 'text'=>'text-gray-700']
                            };
                        @endphp

                        <div class="relative {{ $theme['bg'] }} rounded-[32px] p-6 border {{ $theme['border'] }} shadow-sm hover:shadow-lg hover:-translate-y-2 transition-all duration-500 group flex flex-col justify-between h-full">

                            {{-- Content --}}
                            <div class="relative z-10 flex flex-col items-center text-center">
                                <div class="w-20 h-20 rounded-[24px] {{ $theme['icon'] }} flex items-center justify-center text-white text-3xl shadow-lg mb-5 border-4 border-white">
                                    <i class="{{ $badge->image }}"></i>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 mb-2">{{ $badge->badge_name }}</h3>
                                <p class="text-sm font-medium text-gray-500 line-clamp-2 px-1">{{ $badge->description }}</p>
                            </div>

                            {{-- Stats & Buttons --}}
                            <div class="mt-8 pt-5 border-t border-gray-200/50 relative z-10">
                                <div class="flex justify-between items-center mb-5">
                                    <div class="text-center w-1/2 border-r border-gray-200/50">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase">Min</p>
                                        <p class="text-lg font-black {{ $theme['text'] }}">{{ $badge->min_point }}</p>
                                    </div>
                                    <div class="text-center w-1/2">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase">Max</p>
                                        <span class="text-lg font-black {{ $theme['text'] }}">{{ $badge->max_point }}</span>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="openEditModal('{{ $badge->id }}', '{{ $badge->badge_name }}', '{{ $badge->min_point }}', '{{ $badge->max_point }}', '{{ $badge->description }}', '{{ $badge->image }}', '{{ $badge->category }}')"
                                        class="flex-1 py-3.5 rounded-2xl bg-white border border-gray-100 text-gray-800 font-bold text-sm shadow-sm hover:bg-gray-900 hover:text-white transition-all flex items-center justify-center gap-2">
                                        <i class="fas fa-sliders-h"></i> <span>Edit</span>
                                    </button>
                                    <button onclick="confirmDelete('{{ $badge->id }}', '{{ $badge->badge_name }}')"
                                        class="w-12 py-3.5 rounded-2xl bg-red-50 border border-red-100 text-red-500 font-bold text-sm shadow-sm hover:bg-red-500 hover:text-white hover:border-red-500 transition-all flex items-center justify-center"
                                        title="Hapus Badge">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>

                                <form id="delete-form-{{ $badge->id }}" action="{{ route('badge.destroy', $badge->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-24 text-center bg-white rounded-[32px] border-2 border-dashed border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900">Belum Ada Badge</h3>
                            <p class="text-gray-500 text-sm mb-4">Silakan buat badge pertama Anda.</p>
                            <button onclick="openCreateModal()" class="px-5 py-2 rounded-xl bg-[#5454FF] text-white text-sm font-bold">Buat Badge</button>
                        </div>
                    @endforelse
                </div>
            </main>
        </div>
    </div>

    {{-- ================= MODAL TAMBAH (SPLIT VIEW LIVE PREVIEW) ================= --}}
    <div id="createModal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeCreateModal()"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            {{-- Modal Lebar (Max-w-5xl) --}}
            <div class="relative w-full max-w-5xl transform overflow-hidden rounded-[32px] bg-white shadow-2xl transition-all">

                {{-- Header --}}
                <div class="px-8 pt-8 pb-4 bg-white border-b border-gray-100 flex justify-between items-start">
                    <div>
                        <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-bold uppercase tracking-wider mb-2">New Badge</span>
                        <h3 class="text-2xl font-black text-gray-900 leading-tight">Buat Badge Baru</h3>
                        <p class="text-sm text-gray-500 mt-1">Isi detail di kiri, lihat hasil di kanan.</p>
                    </div>
                    <button onclick="closeCreateModal()" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 flex items-center justify-center"><i class="fas fa-times"></i></button>
                </div>

                <div class="flex flex-col lg:flex-row h-full max-h-[80vh] overflow-hidden">

                    {{-- KOLOM KIRI: FORM INPUT --}}
                    <form action="{{ route('badge.store') }}" method="POST" class="flex-1 px-8 py-6 overflow-y-auto custom-scrollbar">
                        @csrf
                        <div class="space-y-6">

                            {{-- Nama --}}
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Badge</label>
                                <input type="text" name="badge_name" id="inputName" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl font-bold focus:border-indigo-500 focus:bg-white transition-all" placeholder="Contoh: Master" required oninput="updateBadgePreview()">
                            </div>

                            {{-- Visual Icon Picker --}}
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Pilih Icon</label>
                                <div class="grid grid-cols-6 gap-3">
                                    @php
                                        $icons = [
                                            'fas fa-trophy', 'fas fa-medal', 'fas fa-crown', 'fas fa-award',
                                            'fas fa-star', 'fas fa-bolt', 'fas fa-fire', 'fas fa-gem',
                                            'fas fa-shield-alt', 'fas fa-certificate', 'fas fa-thumbs-up', 'fas fa-rocket',
                                            'fas fa-graduation-cap', 'fas fa-book', 'fas fa-flask', 'fas fa-lightbulb',
                                            'fas fa-puzzle-piece', 'fas fa-gamepad', 'fas fa-heart', 'fas fa-flag',
                                            'fas fa-anchor', 'fas fa-feather-alt', 'fas fa-magic', 'fas fa-dragon'
                                        ];
                                    @endphp
                                    @foreach($icons as $icon)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="image" value="{{ $icon }}" class="hidden peer" required onchange="updateBadgePreview()">
                                            <div class="aspect-square rounded-xl bg-gray-50 border-2 border-transparent flex items-center justify-center text-gray-400 text-xl peer-checked:border-[#5454FF] peer-checked:bg-indigo-50 peer-checked:text-[#5454FF] hover:bg-gray-100 transition-all">
                                                <i class="{{ $icon }}"></i>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Visual Color Picker --}}
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Pilih Tema Warna</label>
                                <div class="flex flex-wrap gap-4">
                                    @php
                                        $colors = [
                                            ['val'=>'Yellow', 'bg'=>'bg-amber-400'], ['val'=>'Blue', 'bg'=>'bg-blue-500'],
                                            ['val'=>'Green', 'bg'=>'bg-emerald-500'], ['val'=>'Teal', 'bg'=>'bg-cyan-400'],
                                            ['val'=>'Red', 'bg'=>'bg-rose-500'], ['val'=>'Pink', 'bg'=>'bg-pink-500'],
                                            ['val'=>'Purple', 'bg'=>'bg-purple-500'], ['val'=>'Indigo', 'bg'=>'bg-indigo-600'],
                                            ['val'=>'Orange', 'bg'=>'bg-orange-500'], ['val'=>'Lime', 'bg'=>'bg-lime-500'],
                                            ['val'=>'Slate', 'bg'=>'bg-slate-700'],
                                        ];
                                    @endphp
                                    @foreach($colors as $color)
                                        <label class="cursor-pointer group/color relative">
                                            <input type="radio" name="category" value="{{ $color['val'] }}" class="hidden peer" required onchange="updateBadgePreview()">
                                            <div class="w-10 h-10 rounded-full {{ $color['bg'] }} ring-2 ring-transparent ring-offset-2 peer-checked:ring-gray-900 transition-all shadow-sm"></div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Poin --}}
                            <div class="grid grid-cols-2 gap-4">
                                <div class="group">
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Min Point</label>
                                    <input type="number" name="min_point" id="inputMin" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl font-bold text-center focus:border-indigo-500 focus:bg-white" required oninput="updateBadgePreview()">
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Max Point</label>
                                    <input type="number" name="max_point" id="inputMax" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl font-bold text-center focus:border-indigo-500 focus:bg-white" required oninput="updateBadgePreview()">
                                </div>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi</label>
                                <textarea name="description" id="inputDesc" rows="2" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl text-sm focus:border-indigo-500 focus:bg-white resize-none" required oninput="updateBadgePreview()"></textarea>
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full py-4 rounded-2xl bg-[#5454FF] text-white font-bold text-base shadow-xl shadow-indigo-200 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
                                <span>Simpan Badge</span> <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </form>

                    {{-- KOLOM KANAN: LIVE PREVIEW --}}
                    <div class="hidden lg:flex flex-col w-[400px] bg-gray-50 border-l border-gray-100 p-8 items-center justify-center relative overflow-hidden">
                        {{-- Background Decor --}}
                        <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
                        <div class="absolute -bottom-8 -left-8 w-64 h-64 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

                        <div class="relative w-full">
                            <p class="text-center text-xs font-bold text-gray-400 uppercase tracking-widest mb-6">Live Preview</p>

                            {{-- PREVIEW CARD --}}
                            <div id="previewCard" class="relative bg-gradient-to-br from-gray-50 to-white rounded-[32px] p-6 border border-gray-200 shadow-xl transition-all duration-300">
                                <div class="relative z-10 flex flex-col items-center text-center">
                                    {{-- Icon --}}
                                    <div id="previewIconContainer" class="w-20 h-20 rounded-[24px] bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center text-white text-3xl shadow-lg mb-5 border-4 border-white transition-all duration-300">
                                        <i id="previewIcon" class="fas fa-trophy"></i>
                                    </div>
                                    {{-- Teks --}}
                                    <h3 id="previewTitle" class="text-xl font-black text-gray-900 mb-2">Nama Badge</h3>
                                    <p id="previewDesc" class="text-sm font-medium text-gray-500 line-clamp-2 px-1">Deskripsi badge akan muncul di sini secara real-time.</p>
                                </div>

                                {{-- Stats --}}
                                <div class="mt-8 pt-5 border-t border-gray-200/50 relative z-10">
                                    <div class="flex justify-between items-center">
                                        <div class="text-center w-1/2 border-r border-gray-200/50">
                                            <p class="text-[10px] font-bold text-gray-400 uppercase">Min</p>
                                            <p id="previewMin" class="text-lg font-black text-gray-700">0</p>
                                        </div>
                                        <div class="text-center w-1/2">
                                            <p class="text-[10px] font-bold text-gray-400 uppercase">Max</p>
                                            <span id="previewMax" class="text-lg font-black text-gray-700">100</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MODAL EDIT (STANDARD) ================= --}}
    <div id="editModal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-2xl transform overflow-hidden rounded-[32px] bg-white shadow-2xl transition-all">

                <div class="px-8 pt-8 pb-4 bg-white">
                    <div class="flex justify-between items-start">
                        <h3 class="text-3xl font-black text-gray-900">Edit Badge</h3>
                        <button onclick="closeEditModal()" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 text-gray-400 flex items-center justify-center"><i class="fas fa-times"></i></button>
                    </div>
                </div>

                <form id="editForm" method="POST" action="" class="px-8 pb-8 max-h-[80vh] overflow-y-auto custom-scrollbar">
                    @csrf @method('PUT')
                    <div class="space-y-6">

                        <div class="group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Badge</label>
                            <input type="text" name="badge_name" id="modalName" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl font-bold focus:border-indigo-500 focus:bg-white transition-all" required>
                        </div>

                        {{-- Icon Picker Edit --}}
                        <div class="group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Ubah Icon</label>
                            <div class="grid grid-cols-6 sm:grid-cols-8 gap-3">
                                @foreach($icons as $icon)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="image" value="{{ $icon }}" class="hidden peer edit-icon-radio">
                                        <div class="aspect-square rounded-xl bg-gray-50 border-2 border-transparent flex items-center justify-center text-gray-400 text-xl peer-checked:border-[#5454FF] peer-checked:bg-indigo-50 peer-checked:text-[#5454FF] hover:bg-gray-100 transition-all">
                                            <i class="{{ $icon }}"></i>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Color Picker Edit --}}
                        <div class="group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Ubah Tema Warna</label>
                            <div class="flex flex-wrap gap-4">
                                @foreach($colors as $color)
                                    <label class="cursor-pointer group/color relative">
                                        <input type="radio" name="category" value="{{ $color['val'] }}" class="hidden peer edit-color-radio">
                                        <div class="w-10 h-10 rounded-full {{ $color['bg'] }} ring-2 ring-transparent ring-offset-2 peer-checked:ring-gray-900 transition-all shadow-sm"></div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Min Point</label>
                                <input type="number" name="min_point" id="modalMin" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl font-bold text-center focus:border-indigo-500 focus:bg-white" required>
                            </div>
                            <div class="group">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Max Point</label>
                                <input type="number" name="max_point" id="modalMax" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl font-bold text-center focus:border-indigo-500 focus:bg-white" required>
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi</label>
                            <textarea name="description" id="modalDesc" rows="2" class="block w-full px-4 py-3 bg-gray-50 border-2 border-transparent rounded-2xl text-sm focus:border-indigo-500 focus:bg-white resize-none" required></textarea>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full py-4 rounded-2xl bg-[#5454FF] text-white font-bold text-base shadow-xl shadow-indigo-200 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
                            <span>Simpan Perubahan</span> <i class="fas fa-check"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar Logic
            const btn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');

            function toggleSidebar() {
                if(sidebar) sidebar.classList.toggle('-translate-x-full');
                if(overlay) {
                    overlay.classList.toggle('hidden');
                    setTimeout(() => overlay.classList.toggle('opacity-0'), 10);
                }
            }
            if(btn) btn.addEventListener('click', toggleSidebar);
            if(overlay) overlay.addEventListener('click', toggleSidebar);

            // SweetAlert
            @if(session('success'))
                Swal.fire({
                    icon: 'success', title: 'Sukses!', text: "{{ session('success') }}",
                    showConfirmButton: false, timer: 2000,
                    customClass: { popup: 'rounded-[2rem] shadow-2xl p-6 border border-gray-100', title: 'text-2xl font-black font-sans', htmlContainer: 'text-base text-gray-500 font-medium' }
                });
            @endif
        });

        // == LIVE PREVIEW LOGIC (JS MAPPING) ==
        const colorThemes = {
            'Yellow': { card: 'from-amber-50 to-white', border: 'border-amber-100', icon: 'from-amber-400 to-orange-500', text: 'text-amber-700' },
            'Blue':   { card: 'from-blue-50 to-white', border: 'border-blue-100', icon: 'from-blue-400 to-indigo-600', text: 'text-blue-700' },
            'Green':  { card: 'from-emerald-50 to-white', border: 'border-emerald-100', icon: 'from-emerald-400 to-teal-500', text: 'text-emerald-700' },
            'Teal':   { card: 'from-cyan-50 to-white', border: 'border-cyan-100', icon: 'from-cyan-400 to-blue-500', text: 'text-cyan-700' },
            'Red':    { card: 'from-rose-50 to-white', border: 'border-rose-100', icon: 'from-rose-400 to-red-600', text: 'text-rose-700' },
            'Pink':   { card: 'from-fuchsia-50 to-white', border: 'border-pink-100', icon: 'from-fuchsia-400 to-pink-600', text: 'text-pink-700' },
            'Purple': { card: 'from-purple-50 to-white', border: 'border-purple-100', icon: 'from-purple-400 to-violet-600', text: 'text-purple-700' },
            'Indigo': { card: 'from-indigo-50 to-white', border: 'border-indigo-100', icon: 'from-indigo-400 to-blue-700', text: 'text-indigo-700' },
            'Orange': { card: 'from-orange-50 to-white', border: 'border-orange-100', icon: 'from-orange-400 to-red-500', text: 'text-orange-700' },
            'Lime':   { card: 'from-lime-50 to-white', border: 'border-lime-100', icon: 'from-lime-400 to-green-600', text: 'text-lime-700' },
            'Slate':  { card: 'from-slate-50 to-white', border: 'border-slate-200', icon: 'from-slate-600 to-gray-800', text: 'text-slate-700' },
        };

        function updateBadgePreview() {
            // 1. Ambil Element Wrapper Khusus Modal Create
            // Ini kuncinya: kita membatasi pencarian hanya di dalam form Create
            const createModal = document.getElementById('createModal');

            // 2. Get Values (Pastikan ID unik aman)
            const name = document.getElementById('inputName').value;
            const min = document.getElementById('inputMin').value;
            const max = document.getElementById('inputMax').value;
            const desc = document.getElementById('inputDesc').value;

            // 3. Get Selected Radio Values (SCOPED ke createModal)
            const iconRadios = createModal.querySelectorAll('input[name="image"]');
            let selectedIcon = 'fas fa-trophy'; // Default fallback

            // Loop hanya pada radio button di dalam Create Modal
            for (const radio of iconRadios) {
                if(radio.checked) selectedIcon = radio.value;
            }

            const colorRadios = createModal.querySelectorAll('input[name="category"]');
            let selectedColor = 'Blue'; // Default fallback

            // Loop hanya pada radio button di dalam Create Modal
            for (const radio of colorRadios) {
                if(radio.checked) selectedColor = radio.value;
            }

            // --- Logic Update Tampilan (Sama seperti sebelumnya) ---
            const theme = colorThemes[selectedColor] || colorThemes['Blue'];

            // Update Text
            document.getElementById('previewTitle').innerText = name || 'Nama Badge';
            document.getElementById('previewMin').innerText = min || '0';
            document.getElementById('previewMax').innerText = max || '100';
            document.getElementById('previewDesc').innerText = desc || 'Deskripsi badge...';

            // Update Icon
            // Tips: Mengubah className langsung lebih aman untuk FontAwesome WebFonts
            const iconEl = document.getElementById('previewIcon');
            iconEl.className = selectedIcon;

            // Update Colors
            const card = document.getElementById('previewCard');
            const iconContainer = document.getElementById('previewIconContainer');
            const texts = [document.getElementById('previewMin'), document.getElementById('previewMax')];

            // Reset & Apply Card BG/Border
            card.className = `relative bg-gradient-to-br ${theme.card} rounded-[32px] p-6 border ${theme.border} shadow-xl transition-all duration-300`;

            // Reset & Apply Icon BG
            iconContainer.className = `w-20 h-20 rounded-[24px] bg-gradient-to-br ${theme.icon} flex items-center justify-center text-white text-3xl shadow-lg mb-5 border-4 border-white transition-all duration-300`;

            // Reset & Apply Text Colors
            texts.forEach(el => el.className = `text-lg font-black ${theme.text}`);
        }

        // Modal Functions
        function openCreateModal() { document.getElementById('createModal').classList.remove('hidden'); }
        function closeCreateModal() { document.getElementById('createModal').classList.add('hidden'); }

        function openEditModal(id, name, min, max, desc, image, category) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');

            form.action = "{{ url('/dashboard/badge') }}/" + id;
            document.getElementById('modalName').value = name;
            document.getElementById('modalMin').value = min;
            document.getElementById('modalMax').value = max;
            document.getElementById('modalDesc').value = desc;

            // Set Selected Icon
            document.querySelectorAll('.edit-icon-radio').forEach(r => r.checked = (r.value === image));
            // Set Selected Color
            document.querySelectorAll('.edit-color-radio').forEach(r => r.checked = (r.value === category));

            modal.classList.remove('hidden');
        }
        function closeEditModal() { document.getElementById('editModal').classList.add('hidden'); }

        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Badge?', text: "Anda akan menghapus \"" + name + "\".", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#EF4444', confirmButtonText: 'Ya, Hapus!',
                customClass: { popup: 'rounded-[2rem] p-6' }
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('delete-form-' + id).submit();
            })
        }
    </script>

@endsection
