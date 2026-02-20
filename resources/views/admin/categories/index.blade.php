@extends('layouts.admin')

@section('content')
    {{-- AREA KONTEN --}}
    <main class="w-full p-6 md:p-10">

        {{-- BAGIAN JUDUL & TOMBOL TAMBAH --}}
        <div class="mb-10 w-full flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Kategori Pelajaran</h1>
                <p class="text-gray-500 mt-3 text-lg font-medium">Kelola topik dan mata pelajaran untuk kuis Anda.</p>
            </div>

            {{-- Tombol Tambah Kategori --}}
                <a href="{{ route('kategori-pelajaran.create') }}"
                   class="inline-flex items-center justify-center px-6 py-3.5 bg-[#5454FF] text-white font-bold rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Kategori
                </a>

        </div>

        {{-- SEARCH BAR (Live Search) --}}
        <div class="mb-10 bg-white p-3 rounded-2xl border border-gray-100 shadow-sm w-full">
            <div class="flex items-center px-6 bg-[#F8F9FD] rounded-xl h-14 w-full">
                <i class="fas fa-search text-gray-400 mr-4 text-xl"></i>
                <input type="text" id="searchInput" placeholder="Cari nama kategori..."
                       class="bg-transparent border-none focus:ring-0 text-lg font-medium w-full text-gray-700 placeholder-gray-400">
            </div>
        </div>

        {{-- GRID DATA --}}
        <div class="w-full">
            <div id="categoryContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-8 w-full">

                @foreach($categories as $index => $item)
                    @php
                        $colors = [
                            ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon_bg' => 'bg-purple-100', 'icon' => 'fa-calculator'],
                            ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'icon_bg' => 'bg-emerald-100', 'icon' => 'fa-dna'],
                            ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'icon_bg' => 'bg-amber-100', 'icon' => 'fa-globe-americas'],
                            ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'icon_bg' => 'bg-rose-100', 'icon' => 'fa-landmark'],
                            ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'icon_bg' => 'bg-sky-100', 'icon' => 'fa-laptop-code'],
                        ];
                        $theme = $colors[$index % count($colors)];
                    @endphp

                    {{-- Card Kategori --}}
                    <div class="category-card bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group relative overflow-hidden h-full flex flex-col justify-between min-h-[320px]">

                        <div class="absolute -top-12 -right-12 h-48 w-48 rounded-full {{ $theme['bg'] }} opacity-40 group-hover:scale-125 transition-transform duration-700"></div>

                        <div class="relative">
                            <div class="flex justify-between items-start mb-6">
                                <div class="h-16 w-16 rounded-3xl {{ $theme['icon_bg'] }} {{ $theme['text'] }} flex items-center justify-center text-3xl shadow-sm">
                                    <i class="fas {{ $item->icon ?? $theme['icon'] }}"></i>
                                </div>

                                
                                    <div class="flex gap-2 relative z-10">
                                        <a href="{{ route('kategori-pelajaran.edit', $item->id) }}"
                                           class="p-2 text-gray-400 hover:text-blue-600 transition-colors" title="Edit">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('kategori-pelajaran.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDelete('{{ $item->id }}', '{{ $item->name }}')"
                                                    class="p-2 text-gray-400 hover:text-red-600 transition-colors"
                                                    title="Hapus">
                                                <i class="fas fa-trash-alt text-lg"></i>
                                            </button>
                                        </form>
                                    </div>

                            </div>

                            <h3 class="category-name text-2xl font-extrabold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors line-clamp-2 leading-tight">
                                {{ $item->name }}
                            </h3>

                            <p class="text-base text-gray-500 leading-relaxed line-clamp-3 mb-6">
                                {{ $item->description ?? 'Tidak ada deskripsi untuk kategori ini.' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-6 pt-6 border-t border-gray-50 mt-auto relative">
                            <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                                <i class="fas fa-layer-group text-lg"></i>
                                {{ $item->quizzes->count() }} Kuis
                            </div>
                            <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                                <i class="fas fa-database text-lg"></i>
                                {{ $item->quizzes->sum('question_count') }} Soal
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </main>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. LIVE SEARCH LOGIC
            const searchInput = document.getElementById('searchInput');
            const cards = document.querySelectorAll('.category-card');

            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase();
                cards.forEach(card => {
                    const name = card.querySelector('.category-name').textContent.toLowerCase();
                    card.style.display = name.includes(term) ? 'flex' : 'none';
                });
            });

            // 2. SUCCESS/ERROR ALERT NOTIFICATION
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2500,
                    customClass: { popup: 'rounded-[32px]' }
                });
            @endif
        });

        // 3. CONFIRM DELETE FUNCTION
        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Kategori?',
                text: `Kategori "${name}" akan dihapus permanen beserta seluruh kuis di dalamnya!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#5454FF',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-[32px]',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold',
                    cancelButton: 'rounded-xl px-6 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endpush
