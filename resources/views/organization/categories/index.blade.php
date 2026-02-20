@extends('layouts.organization')

@section('content')

    {{-- WRAPPER KONTEN UTAMA --}}
    <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]">

        <main class="w-full p-6 md:p-10">

            {{-- BAGIAN JUDUL --}}
            <div class="mb-10 w-full">
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Kategori Pelajaran</h1>
                <p class="text-gray-500 mt-3 text-lg font-medium">Kategori resmi yang disediakan oleh Admin untuk kuis Anda.</p>
            </div>

            {{-- SEARCH BAR (Live Search - Tidak perlu Tag <form>) --}}
            <div class="mb-10 bg-white p-3 rounded-2xl border border-gray-100 shadow-sm w-full">
                <div class="flex items-center px-6 bg-[#F8F9FD] rounded-xl h-14 w-full">
                    <i class="fas fa-search text-gray-400 mr-4 text-xl"></i>
                    <input type="text" id="liveSearchInput" placeholder="Ketik nama kategori di sini..." class="bg-transparent border-none focus:ring-0 text-lg font-medium w-full text-gray-700 placeholder-gray-400">
                </div>
            </div>

            {{-- GRID DATA --}}
            <div class="w-full">
                {{-- ID 'categoryContainer' digunakan untuk referensi JavaScript --}}
                <div id="categoryContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-8 w-full">

                @forelse($categories as $index => $item)
                    @php
                        $colors = [
                            ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon_bg' => 'bg-purple-100', 'icon' => 'fa-calculator'],
                            ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'icon_bg' => 'bg-emerald-100', 'icon' => 'fa-dna'],
                            ['bg' => 'bg-amber-50',  'text' => 'text-amber-600',  'icon_bg' => 'bg-amber-100',  'icon' => 'fa-globe-americas'],
                            ['bg' => 'bg-rose-50',   'text' => 'text-rose-600',   'icon_bg' => 'bg-rose-100',   'icon' => 'fa-landmark'],
                            ['bg' => 'bg-sky-50',    'text' => 'text-sky-600',    'icon_bg' => 'bg-sky-100',    'icon' => 'fa-laptop-code'],
                        ];
                        $theme = $colors[$index % count($colors)];
                    @endphp

                    {{-- Class 'category-card' digunakan untuk filter JS --}}
                    <div class="category-card bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group relative overflow-hidden h-full flex flex-col justify-between min-h-[320px]">

                        <div class="absolute -top-12 -right-12 h-48 w-48 rounded-full {{ $theme['bg'] }} opacity-40 group-hover:scale-125 transition-transform duration-700"></div>

                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-6">
                                <div class="h-16 w-16 rounded-3xl {{ $theme['icon_bg'] }} {{ $theme['text'] }} flex items-center justify-center text-3xl shadow-sm">
                                    <i class="fas {{ $item->icon ?? $theme['icon'] }}"></i>
                                </div>
                            </div>

                            {{-- Class 'category-name' digunakan untuk filter JS --}}
                            <h3 class="category-name text-2xl font-extrabold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors line-clamp-2 leading-tight">
                                {{ $item->name }}
                            </h3>

                            <p class="text-base text-gray-500 leading-relaxed line-clamp-3 mb-6">
                                {{ $item->description ?? 'Kategori standar untuk materi ujian dan latihan soal.' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-6 pt-6 border-t border-gray-50 mt-auto relative z-10">
                            <div class="flex items-center gap-2 text-sm font-bold text-gray-400">
                                <i class="fas fa-layer-group text-lg"></i> {{ $item->quizzes_count }} Kuis
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <i class="fas fa-folder-open text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-gray-900 font-bold text-xl">Belum Ada Kategori</h3>
                        <p class="text-gray-500">Kategori dari Admin akan muncul di sini.</p>
                    </div>
                @endforelse

                </div>
            </div>
        </main>
    </div>

    {{-- SCRIPT LIVE SEARCH (VANILLA JS) --}}
    @push('script')
    <script>
        document.getElementById('liveSearchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const cards = document.querySelectorAll('.category-card');

            cards.forEach(card => {
                const categoryName = card.querySelector('.category-name').innerText.toLowerCase();

                // Jika nama kategori mengandung kata kunci, tampilkan. Jika tidak, sembunyikan.
                if (categoryName.includes(searchTerm)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
    @endpush

@endsection
