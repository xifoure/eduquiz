@extends('layouts.admin')

@section('content')
<main class="w-full p-6 md:p-10">
    {{-- HEADER --}}
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Edit Kategori</h1>
        <p class="text-gray-500 mt-2 text-lg">Sesuaikan informasi untuk kategori: <span class="text-[#5454FF] font-bold">{{ $category->name }}</span></p>
    </div>

    {{-- FORM CONTAINER --}}
    <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm max-w-3xl">
        <form action="{{ route('kategori-pelajaran.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-8">
                {{-- NAMA KATEGORI --}}
                <div>
                    <label class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-3">Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                           class="w-full px-6 py-4 bg-[#F8F9FD] border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-gray-700 font-bold text-lg placeholder-gray-400 shadow-sm"
                           placeholder="Contoh: Matematika Dasar">
                </div>

                {{-- DESKRIPSI --}}
                <div>
                    <label class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-3">Deskripsi Kategori</label>
                    <textarea name="description" rows="4"
                              class="w-full px-6 py-4 bg-[#F8F9FD] border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-gray-700 font-medium placeholder-gray-400 shadow-sm"
                              placeholder="Berikan penjelasan singkat tentang kategori ini...">{{ old('description', $category->description) }}</textarea>
                </div>

                {{-- ICON PICKER --}}
                <div>
                    <label class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-4">Pilih Ikon Baru</label>
                    <input type="hidden" name="icon" id="selected_icon" value="{{ $category->icon }}">

                    <div class="grid grid-cols-5 sm:grid-cols-10 gap-3 p-6 bg-[#F8F9FD] rounded-[24px] border border-gray-100 max-h-60 overflow-y-auto custom-scrollbar">
                        @php
                            $icons = [
                                'fa-book', 'fa-calculator', 'fa-dna', 'fa-globe-americas', 'fa-landmark',
                                'fa-laptop-code', 'fa-flask', 'fa-palette', 'fa-atom', 'fa-brain',
                                'fa-microscope', 'fa-user-graduate', 'fa-language', 'fa-music', 'fa-futbol'
                            ];
                        @endphp
                        @foreach($icons as $icon)
                            <button type="button" onclick="selectIcon('{{ $icon }}')" id="btn-{{ $icon }}"
                                    class="icon-option h-12 w-12 flex items-center justify-center rounded-xl transition-all duration-300 {{ $category->icon == $icon ? 'bg-[#5454FF] text-white shadow-lg shadow-indigo-200 ring-4 ring-indigo-100' : 'bg-white text-gray-400 hover:bg-indigo-50 hover:text-indigo-500 border border-gray-100' }}">
                                <i class="fas {{ $icon }} text-lg"></i>
                            </button>
                        @endforeach
                    </div>

                    {{-- PREVIEW IKON TERPILIH --}}
                    <div class="mt-6 flex items-center gap-5 p-5 bg-indigo-50/50 rounded-2xl border border-dashed border-indigo-200 w-full sm:w-fit">
                        <div id="icon-preview" class="h-16 w-16 rounded-2xl bg-white text-[#5454FF] flex items-center justify-center text-3xl shadow-md border border-white">
                            <i class="fas {{ $category->icon }}"></i>
                        </div>
                        <div>
                            <p class="text-xs font-black text-indigo-400 uppercase tracking-widest">Ikon Terpilih</p>
                            <span id="icon-name-display" class="text-lg font-extrabold text-indigo-900 italic">{{ $category->icon }}</span>
                        </div>
                    </div>
                </div>

                {{-- AKSI TOMBOL --}}
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <button type="submit" class="flex-1 bg-[#5454FF] text-white px-8 py-4 rounded-2xl font-black text-lg hover:bg-indigo-700 hover:-translate-y-1 transition-all duration-300 shadow-xl shadow-indigo-100">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('kategori-pelajaran.index') }}" class="flex-1 bg-gray-100 text-gray-500 px-8 py-4 rounded-2xl font-black text-lg hover:bg-gray-200 text-center transition-all duration-300">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</main>
@endsection

@push('script')
<script>
    function selectIcon(iconName) {
        // Update input hidden
        document.getElementById('selected_icon').value = iconName;

        // Update tampilan preview
        document.getElementById('icon-preview').innerHTML = `<i class="fas ${iconName}"></i>`;
        document.getElementById('icon-name-display').innerText = iconName;

        // Reset semua tombol ikon
        document.querySelectorAll('.icon-option').forEach(btn => {
            btn.classList.remove('bg-[#5454FF]', 'text-white', 'shadow-lg', 'shadow-indigo-200', 'ring-4', 'ring-indigo-100');
            btn.classList.add('bg-white', 'text-gray-400', 'border-gray-100');
        });

        // Highlight ikon yang dipilih
        const activeBtn = document.getElementById('btn-' + iconName);
        if(activeBtn) {
            activeBtn.classList.remove('bg-white', 'text-gray-400', 'border-gray-100');
            activeBtn.classList.add('bg-[#5454FF]', 'text-white', 'shadow-lg', 'shadow-indigo-200', 'ring-4', 'ring-indigo-100');
        }
    }
</script>
@endpush
