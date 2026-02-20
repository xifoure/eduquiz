@extends('layouts.admin')

@section('content')
<main class="w-full p-6 md:p-10">
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Tambah Kategori</h1>
        <p class="text-gray-500 mt-2">Buat topik baru untuk mengelompokkan soal-soal.</p>
    </div>

    <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm max-w-2xl">
        <form action="{{ route('kategori-pelajaran.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                {{-- Nama Kategori --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori</label>
                    <input type="text" name="name" required
                           class="w-full px-5 py-4 bg-[#F8F9FD] border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-gray-700 font-medium"
                           placeholder="Contoh: Matematika, IPA, Laravel...">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full px-5 py-4 bg-[#F8F9FD] border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-gray-700 font-medium"
                              placeholder="Jelaskan isi dari kategori ini..."></textarea>
                </div>

                {{-- ICON PICKER SECTION --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3">Pilih Ikon Visual</label>

                    {{-- Input Hidden untuk Database --}}
                    <input type="hidden" name="icon" id="selected_icon" value="fa-book">

                    {{-- Container Grid Ikon --}}
                    <div class="grid grid-cols-5 sm:grid-cols-8 gap-3 p-4 bg-[#F8F9FD] rounded-2xl border border-gray-100 max-h-48 overflow-y-auto custom-scrollbar">
                        @php
                            $icons = [
                                'fa-book', 'fa-calculator', 'fa-dna', 'fa-globe-americas', 'fa-flask',
                                'fa-laptop-code', 'fa-palette', 'fa-microscope', 'fa-music', 'fa-atom',
                                'fa-brain', 'fa-chart-line', 'fa-code', 'fa-compass', 'fa-database',
                                'fa-feather', 'fa-history', 'fa-language', 'fa-landmark', 'fa-medkit'
                            ];
                        @endphp

                        @foreach($icons as $icon)
                            <button type="button"
                                    onclick="selectIcon('{{ $icon }}')"
                                    id="btn-{{ $icon }}"
                                    class="icon-option h-12 w-12 flex items-center justify-center rounded-xl bg-white border border-gray-200 text-gray-400 hover:text-[#5454FF] hover:border-[#5454FF] transition-all shadow-sm">
                                <i class="fas {{ $icon }} text-xl"></i>
                            </button>
                        @endforeach
                    </div>

                    {{-- Preview Hasil Pilihan --}}
                    <div class="mt-4 flex items-center gap-4 bg-indigo-50/50 p-4 rounded-2xl border border-dashed border-indigo-200 w-fit">
                        <span class="text-xs font-bold text-indigo-400 uppercase">Preview:</span>
                        <div id="icon-preview" class="h-12 w-12 rounded-xl bg-white text-[#5454FF] flex items-center justify-center shadow-sm text-2xl">
                            <i class="fas fa-book"></i>
                        </div>
                        <span id="icon-name-display" class="text-sm font-bold text-indigo-900">fa-book</span>
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="bg-[#5454FF] text-white px-8 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">
                        Simpan Kategori
                    </button>
                    <a href="{{ route('kategori-pelajaran.index') }}" class="bg-gray-100 text-gray-600 px-8 py-4 rounded-2xl font-bold hover:bg-gray-200 transition-all">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</main>

@push('script')
<script>
    function selectIcon(iconName) {
        // 1. Update value input hidden
        document.getElementById('selected_icon').value = iconName;

        // 2. Update Preview visual & teks
        document.getElementById('icon-preview').innerHTML = `<i class="fas ${iconName}"></i>`;
        document.getElementById('icon-name-display').innerText = iconName;

        // 3. Reset style tombol lain
        document.querySelectorAll('.icon-option').forEach(btn => {
            btn.classList.remove('border-[#5454FF]', 'text-[#5454FF]', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
            btn.classList.add('border-gray-200', 'text-gray-400', 'bg-white');
        });

        // 4. Highlight tombol yang dipilih
        const activeBtn = document.getElementById('btn-' + iconName);
        if(activeBtn) {
            activeBtn.classList.add('border-[#5454FF]', 'text-[#5454FF]', 'bg-indigo-50', 'ring-2', 'ring-indigo-200');
            activeBtn.classList.remove('border-gray-200', 'text-gray-400', 'bg-white');
        }
    }

    // Inisialisasi ikon pertama saat load
    document.addEventListener('DOMContentLoaded', function() {
        selectIcon('fa-book');
    });
</script>
@endpush
@endsection
