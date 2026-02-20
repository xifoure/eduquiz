@extends('layouts.organization')

@section('content')
    {{-- LOADING OVERLAY --}}
    <div id="loadingOverlay" class="fixed inset-0 z-50 bg-white/60 backdrop-blur-[3px] hidden flex-col items-center justify-center transition-all duration-300">
        <div class="relative">
            <div class="h-20 w-20 rounded-full border-[5px] border-indigo-50 border-t-[#5454FF] animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <i class="fas fa-bolt text-[#5454FF] text-2xl animate-pulse"></i>
            </div>
        </div>
        <p class="mt-5 text-gray-600 font-bold animate-pulse tracking-wide text-lg">Memproses Data...</p>
    </div>

    <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]" id="mainContent">

        {{-- Header Mobile --}}
        <header class="md:hidden bg-white/90 backdrop-blur-md border-b border-gray-100 p-4 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-3">
                <button id="mobileMenuBtn" class="text-gray-600 focus:outline-none active:scale-90 transition-transform">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <span class="font-extrabold text-gray-900 tracking-tight">Daftar Kuis</span>
            </div>
        </header>

        <main class="w-full p-6 md:p-10 pb-24 max-w-[1600px] mx-auto">

            {{-- Header & Action Button --}}
            <div class="flex flex-col xl:flex-row justify-between items-start xl:items-end mb-10 gap-6 w-full animate__animated animate__fadeIn">
                <div class="space-y-2">
                    <h1 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight leading-tight">
                        Manajemen <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#5454FF] to-indigo-400">Kuis</span>
                    </h1>
                    <p class="text-gray-500 text-lg font-medium">Pusat kontrol evaluasi dan ujian organisasi Anda.</p>
                </div>
                <a href="{{ route('quizzes.create') }}"
                   class="group relative flex items-center gap-3 bg-[#5454FF] hover:bg-[#4343CC] text-white px-8 py-4 rounded-[24px] font-bold shadow-xl shadow-indigo-200 hover:shadow-indigo-400 hover:-translate-y-1 active:scale-95 transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-shine"></div>
                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center group-hover:rotate-90 transition-transform duration-300">
                        <i class="fas fa-plus text-sm"></i>
                    </div>
                    <span class="tracking-wide">Buat Kuis Baru</span>
                </a>
            </div>

            {{-- SEARCH & FILTER BAR (NEW CUSTOM UI) --}}
            <div class="mb-12 sticky top-6 z-20 animate__animated animate__fadeInDown">
                <form id="filterForm" action="{{ route('quizzes.index') }}" method="GET"
                      class="bg-white/80 backdrop-blur-xl p-3 rounded-[32px] shadow-2xl shadow-gray-200/50 border border-white/50 flex flex-col lg:flex-row gap-4 ring-1 ring-gray-100">

                    {{-- 1. Search Bar --}}
                    <div class="w-full lg:w-[400px] relative group bg-gray-50/50 hover:bg-white rounded-[24px] transition-colors duration-300 border border-transparent hover:border-gray-200 focus-within:border-[#5454FF] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#5454FF]/10">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 group-focus-within:text-[#5454FF] text-lg transition-colors duration-300"></i>
                        </div>
                        <input type="text" id="quizSearchInput" name="search" value="{{ request('search') }}"
                            class="block w-full pl-14 pr-6 py-4 bg-transparent rounded-[24px] text-gray-900 font-bold placeholder-gray-400 text-sm outline-none"
                            placeholder="Cari judul kuis..." autocomplete="off">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 w-full lg:flex-1">

                        {{-- 2. Custom Dropdown: Mapel --}}
                        @php
                            $currentCatId = request('category_id');
                            $currentCatName = $all_categories->where('id', $currentCatId)->first()->name ?? 'Semua Mapel';
                        @endphp
                        <div class="relative flex-1 custom-dropdown" id="dropdown-category">
                            <input type="hidden" name="category_id" value="{{ $currentCatId }}">
                            <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-6 py-4 bg-gray-50/50 hover:bg-white border border-transparent hover:border-gray-200 rounded-[24px] transition-all duration-300 group focus:ring-4 focus:ring-[#5454FF]/10 focus:border-[#5454FF]">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <i class="fas fa-book text-gray-400 group-hover:text-[#5454FF] transition-colors"></i>
                                    <span class="font-bold text-gray-700 text-sm truncate select-label">{{ $currentCatName }}</span>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-300 arrow-icon"></i>
                            </button>
                            {{-- Dropdown Menu --}}
                            <div class="dropdown-menu hidden absolute top-full left-0 w-full mt-2 bg-white rounded-[24px] shadow-xl shadow-indigo-100 border border-gray-100 overflow-hidden z-50 transform origin-top transition-all duration-200 opacity-0 scale-95">
                                <div class="max-h-[300px] overflow-y-auto custom-scrollbar p-2">
                                    <div class="dropdown-item px-4 py-3 rounded-xl hover:bg-indigo-50 cursor-pointer transition-colors flex items-center justify-between group {{ !$currentCatId ? 'bg-indigo-50/50' : '' }}" data-value="">
                                        <span class="text-sm font-bold text-gray-700 group-hover:text-[#5454FF]">Semua Mapel</span>
                                        @if(!$currentCatId) <i class="fas fa-check text-[#5454FF] text-xs"></i> @endif
                                    </div>
                                    @foreach($all_categories as $cat)
                                        <div class="dropdown-item px-4 py-3 rounded-xl hover:bg-indigo-50 cursor-pointer transition-colors flex items-center justify-between group {{ $currentCatId == $cat->id ? 'bg-indigo-50/50' : '' }}" data-value="{{ $cat->id }}">
                                            <span class="text-sm font-bold text-gray-700 group-hover:text-[#5454FF]">{{ $cat->name }}</span>
                                            @if($currentCatId == $cat->id) <i class="fas fa-check text-[#5454FF] text-xs"></i> @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- 3. Custom Dropdown: Tipe --}}
                        @php
                            $currentTypeId = request('quiz_type_id');
                            $currentTypeName = $all_types->where('id', $currentTypeId)->first()->name ?? 'Semua Tipe';
                        @endphp
                        <div class="relative flex-1 custom-dropdown" id="dropdown-type">
                            <input type="hidden" name="quiz_type_id" value="{{ $currentTypeId }}">
                            <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-6 py-4 bg-gray-50/50 hover:bg-white border border-transparent hover:border-gray-200 rounded-[24px] transition-all duration-300 group focus:ring-4 focus:ring-[#5454FF]/10 focus:border-[#5454FF]">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <i class="fas fa-tags text-gray-400 group-hover:text-[#5454FF] transition-colors"></i>
                                    <span class="font-bold text-gray-700 text-sm truncate select-label">{{ $currentTypeName }}</span>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-300 arrow-icon"></i>
                            </button>
                            {{-- Dropdown Menu --}}
                            <div class="dropdown-menu hidden absolute top-full left-0 w-full mt-2 bg-white rounded-[24px] shadow-xl shadow-indigo-100 border border-gray-100 overflow-hidden z-50 transform origin-top transition-all duration-200 opacity-0 scale-95">
                                <div class="max-h-[300px] overflow-y-auto custom-scrollbar p-2">
                                    <div class="dropdown-item px-4 py-3 rounded-xl hover:bg-indigo-50 cursor-pointer transition-colors flex items-center justify-between group {{ !$currentTypeId ? 'bg-indigo-50/50' : '' }}" data-value="">
                                        <span class="text-sm font-bold text-gray-700 group-hover:text-[#5454FF]">Semua Tipe</span>
                                        @if(!$currentTypeId) <i class="fas fa-check text-[#5454FF] text-xs"></i> @endif
                                    </div>
                                    @foreach($all_types as $type)
                                        <div class="dropdown-item px-4 py-3 rounded-xl hover:bg-indigo-50 cursor-pointer transition-colors flex items-center justify-between group {{ $currentTypeId == $type->id ? 'bg-indigo-50/50' : '' }}" data-value="{{ $type->id }}">
                                            <span class="text-sm font-bold text-gray-700 group-hover:text-[#5454FF]">{{ $type->name }}</span>
                                            @if($currentTypeId == $type->id) <i class="fas fa-check text-[#5454FF] text-xs"></i> @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- 4. Custom Dropdown: Sortir --}}
                        @php
                            $sortMap = [
                                'latest' => 'Terbaru',
                                'oldest' => 'Terlama',
                                'a-z' => 'Judul (A-Z)',
                                'z-a' => 'Judul (Z-A)'
                            ];
                            $currentSort = request('sort', 'latest');
                            $currentSortName = $sortMap[$currentSort] ?? 'Terbaru';
                        @endphp
                        <div class="relative w-full sm:w-[180px] custom-dropdown" id="dropdown-sort">
                            <input type="hidden" name="sort" value="{{ $currentSort }}">
                            <button type="button" class="dropdown-trigger w-full flex items-center justify-between px-6 py-4 bg-gray-50/50 hover:bg-white border border-transparent hover:border-gray-200 rounded-[24px] transition-all duration-300 group focus:ring-4 focus:ring-[#5454FF]/10 focus:border-[#5454FF]">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <i class="fas fa-sort-amount-down text-gray-400 group-hover:text-[#5454FF] transition-colors"></i>
                                    <span class="font-bold text-gray-700 text-sm truncate select-label">{{ $currentSortName }}</span>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-300 arrow-icon"></i>
                            </button>
                            {{-- Dropdown Menu --}}
                            <div class="dropdown-menu hidden absolute right-0 w-full sm:w-[220px] mt-2 bg-white rounded-[24px] shadow-xl shadow-indigo-100 border border-gray-100 overflow-hidden z-50 transform origin-top transition-all duration-200 opacity-0 scale-95">
                                <div class="p-2">
                                    @foreach($sortMap as $key => $label)
                                        <div class="dropdown-item px-4 py-3 rounded-xl hover:bg-indigo-50 cursor-pointer transition-colors flex items-center justify-between group {{ $currentSort == $key ? 'bg-indigo-50/50' : '' }}" data-value="{{ $key }}">
                                            <span class="text-sm font-bold text-gray-700 group-hover:text-[#5454FF]">{{ $label }}</span>
                                            @if($currentSort == $key) <i class="fas fa-check text-[#5454FF] text-xs"></i> @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Reset Button --}}
                        @if(request()->anyFilled(['search', 'category_id', 'quiz_type_id', 'sort']))
                            <a href="{{ route('quizzes.index') }}" onclick="showLoading()"
                               class="flex items-center justify-center bg-rose-50 hover:bg-rose-500 text-rose-500 hover:text-white w-14 h-14 sm:w-auto sm:px-6 rounded-[24px] transition-all duration-300 animate__animated animate__zoomIn group border border-rose-100 hover:border-rose-500 shadow-lg shadow-rose-100 hover:shadow-rose-300"
                               title="Reset Filter">
                                <i class="fas fa-redo-alt transition-transform group-hover:rotate-180 duration-500"></i>
                                <span class="hidden sm:inline ml-2 font-bold text-sm">Reset</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- CONTENT GRID --}}
            <div id="quizContainer" class="space-y-16 w-full min-h-[50vh]">
                @forelse($categories_with_quizzes as $cat)
                    @if($cat->quizzes->count() > 0)
                    <div class="category-section w-full scroll-mt-36">
                        <div class="flex items-center gap-5 mb-8 px-2 animate__animated animate__fadeInLeft">
                            <div class="h-16 w-16 rounded-[20px] bg-white shadow-lg shadow-indigo-100/50 border border-white text-[#5454FF] flex items-center justify-center text-2xl transform transition-transform hover:rotate-6 hover:scale-105 duration-300">
                                <i class="fas {{ $cat->icon ?? 'fa-layer-group' }}"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-gray-800 tracking-tight">{{ $cat->name }}</h2>
                                <div class="flex items-center gap-2 mt-1.5">
                                    <span class="relative flex h-2.5 w-2.5">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                                    </span>
                                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">{{ $cat->quizzes->count() }} Kuis Tersedia</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                            @foreach($cat->quizzes as $index => $quiz)
                                @php
                                    $status = strtolower($quiz->quiz_status ?? 'draft');
                                    $isActive = ($status == 'active' || $status == 'aktif');
                                    $startDate = \Carbon\Carbon::parse($quiz->start_limit);
                                @endphp

                                <div class="quiz-card-wrapper h-full" style="animation-delay: {{ $index * 0.05 }}s">
                                    <div class="group relative bg-white rounded-[32px] p-1 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 hover:shadow-[0_20px_50px_rgb(84,84,255,0.15)] hover:border-indigo-100 hover:-translate-y-2 transition-all duration-500 flex flex-col h-full overflow-hidden animate__animated animate__fadeInUp">

                                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-full -mr-20 -mt-20 transition-transform group-hover:scale-150 duration-700 opacity-50"></div>
                                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-rose-50 to-orange-50 rounded-full -ml-16 -mb-16 transition-transform group-hover:scale-125 duration-700 opacity-30"></div>

                                        <div class="p-7 flex flex-col h-full relative z-10">
                                            <div class="flex justify-between items-start mb-6">
                                                <span class="px-3 py-1.5 rounded-xl bg-gray-50 text-gray-600 border border-gray-200 text-[10px] font-black uppercase tracking-wider group-hover:bg-[#5454FF] group-hover:text-white group-hover:border-[#5454FF] transition-colors duration-300">
                                                    {{ $quiz->quizType->name ?? 'Kuis' }}
                                                </span>
                                                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full {{ $isActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100' }}">
                                                    <span class="relative flex h-2 w-2">
                                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 {{ $isActive ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                                                        <span class="relative inline-flex rounded-full h-2 w-2 {{ $isActive ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                                    </span>
                                                    <span class="text-[10px] font-bold uppercase tracking-widest">{{ $quiz->quiz_status }}</span>
                                                </div>
                                            </div>

                                            <div class="mb-6 flex-1">
                                                <h3 class="quiz-title text-xl font-black text-gray-900 mb-2 leading-snug group-hover:text-[#5454FF] transition-colors line-clamp-2" title="{{ $quiz->quiz_name }}">
                                                    {{ $quiz->quiz_name }}
                                                </h3>
                                                <span class="inline-flex items-center text-[10px] text-gray-400 font-bold bg-gray-50 px-2 py-1 rounded-md tracking-wide border border-gray-100 font-mono">
                                                    ID: #{{ $quiz->id }}
                                                </span>
                                            </div>

                                            <div class="grid grid-cols-2 gap-3 mb-8">
                                                <div class="bg-gray-50/80 rounded-2xl p-3 border border-gray-100 group-hover:bg-white group-hover:shadow-sm transition-all duration-300 text-center">
                                                    <div class="text-[#5454FF] text-sm mb-1"><i class="fas fa-layer-group"></i></div>
                                                    <div class="text-[11px] font-black text-gray-700 uppercase">{{ $quiz->question_count }} Soal</div>
                                                </div>
                                                <div class="bg-gray-50/80 rounded-2xl p-3 border border-gray-100 group-hover:bg-white group-hover:shadow-sm transition-all duration-300 text-center">
                                                    <div class="text-orange-500 text-sm mb-1"><i class="fas fa-history"></i></div>
                                                    <div class="text-[11px] font-black text-gray-700 uppercase">{{ $quiz->retry }}x Limit</div>
                                                </div>
                                            </div>

                                            <div class="pt-5 border-t border-dashed border-gray-100 flex items-center justify-between mt-auto">
                                                <div class="flex items-center gap-2 text-gray-400 group-hover:text-indigo-500 transition-colors">
                                                    <i class="far fa-calendar-alt text-xs"></i>
                                                    <span class="text-xs font-bold">{{ $startDate->format('d M Y') }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('quizzes.show', $quiz->id) }}" class="h-10 w-10 rounded-xl bg-gray-50 border border-gray-200 text-gray-500 hover:bg-[#5454FF] hover:text-white hover:border-[#5454FF] hover:rotate-6 flex items-center justify-center transition-all shadow-sm" title="Lihat Detail">
                                                        <i class="fas fa-eye text-sm"></i>
                                                    </a>
                                                    <button onclick="confirmDelete('{{ $quiz->id }}', '{{ $quiz->quiz_name }}')" class="h-10 w-10 rounded-xl bg-gray-50 border border-gray-200 text-gray-400 hover:bg-rose-500 hover:text-white hover:border-rose-500 hover:-rotate-6 flex items-center justify-center transition-all shadow-sm" title="Hapus">
                                                        <i class="fas fa-trash-alt text-sm"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <form id="delete-form-{{ $quiz->id }}" action="{{ route('quizzes.destroy', $quiz->id) }}" method="POST" class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @empty
                    <div class="flex flex-col items-center justify-center py-32 text-center animate__animated animate__zoomIn">
                        <div class="relative mb-8 group cursor-pointer">
                            <div class="absolute inset-0 bg-indigo-200 rounded-full blur-3xl opacity-30 animate-pulse group-hover:opacity-50 transition-opacity"></div>
                            <div class="relative bg-white p-10 rounded-[50px] shadow-2xl shadow-indigo-100 border border-white transform group-hover:scale-110 transition-transform duration-500">
                                <i class="fas fa-folder-open text-7xl text-[#5454FF]"></i>
                            </div>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900 mb-4">Belum Ada Kuis</h3>
                        <p class="text-gray-500 max-w-md mx-auto font-medium text-lg leading-relaxed mb-8">
                            Data kuis belum tersedia. Mulai langkah Anda dengan membuat kuis pertama atau ubah filter pencarian.
                        </p>
                        @if(request()->anyFilled(['search', 'category_id', 'quiz_type_id']))
                            <a href="{{ route('quizzes.index') }}" onclick="showLoading()" class="px-8 py-4 bg-gray-900 text-white rounded-2xl font-bold hover:bg-gray-800 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                                <i class="fas fa-sync-alt mr-2 animate-spin-slow"></i> Reset Pencarian
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            <div id="noResults" class="hidden flex-col items-center justify-center py-32 bg-white/50 backdrop-blur-sm rounded-[40px] border border-dashed border-gray-300 animate__animated animate__fadeIn">
                <i class="fas fa-search text-gray-300 text-7xl mb-6"></i>
                <h3 class="text-gray-900 font-black text-2xl">Kuis tidak ditemukan</h3>
                <p class="text-gray-400 mt-2 font-medium mb-8">Coba gunakan kata kunci atau filter yang berbeda.</p>
                <button onclick="document.getElementById('quizSearchInput').value = ''; document.getElementById('quizSearchInput').dispatchEvent(new Event('input'));"
                        class="px-8 py-3 bg-[#5454FF] hover:bg-[#4343CC] text-white rounded-xl font-bold transition-all shadow-lg hover:shadow-indigo-200">
                    Bersihkan Pencarian
                </button>
            </div>
        </main>
    </div>

    @push('script')
    <script>
        function showLoading() {
            document.getElementById('loadingOverlay').classList.remove('hidden');
            document.getElementById('loadingOverlay').classList.add('flex');
        }

        document.addEventListener('DOMContentLoaded', function () {

            // --- 1. Custom Dropdown Logic (Pure Vanilla JS) ---
            const dropdowns = document.querySelectorAll('.custom-dropdown');

            dropdowns.forEach(dropdown => {
                const trigger = dropdown.querySelector('.dropdown-trigger');
                const menu = dropdown.querySelector('.dropdown-menu');
                const input = dropdown.querySelector('input[type="hidden"]');
                const items = dropdown.querySelectorAll('.dropdown-item');
                const arrow = dropdown.querySelector('.arrow-icon');
                const label = dropdown.querySelector('.select-label');

                // Toggle Menu
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    // Close other dropdowns first
                    dropdowns.forEach(d => {
                        if (d !== dropdown) {
                            d.querySelector('.dropdown-menu').classList.add('hidden', 'opacity-0', 'scale-95');
                            d.querySelector('.arrow-icon').classList.remove('rotate-180', 'text-[#5454FF]');
                        }
                    });

                    // Toggle current
                    const isOpen = !menu.classList.contains('hidden');
                    if (isOpen) {
                        closeMenu();
                    } else {
                        openMenu();
                    }
                });

                function openMenu() {
                    menu.classList.remove('hidden');
                    // Small delay to allow transition
                    requestAnimationFrame(() => {
                        menu.classList.remove('opacity-0', 'scale-95');
                    });
                    arrow.classList.add('rotate-180', 'text-[#5454FF]');
                    trigger.classList.add('border-[#5454FF]', 'ring-4', 'ring-[#5454FF]/10', 'bg-white');
                }

                function closeMenu() {
                    menu.classList.add('opacity-0', 'scale-95');
                    arrow.classList.remove('rotate-180', 'text-[#5454FF]');
                    trigger.classList.remove('border-[#5454FF]', 'ring-4', 'ring-[#5454FF]/10', 'bg-white');

                    // Wait for transition to finish before hiding
                    setTimeout(() => {
                        menu.classList.add('hidden');
                    }, 200);
                }

                // Handle Item Selection
                items.forEach(item => {
                    item.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const value = item.getAttribute('data-value');

                        // Update UI
                        input.value = value;
                        label.textContent = item.querySelector('span').textContent;

                        // Close menu with animation
                        closeMenu();

                        // Submit Form with Delay (Loading Effect)
                        showLoading();
                        setTimeout(() => {
                            document.getElementById('filterForm').submit();
                        }, 500);
                    });
                });

                // Close when clicking outside
                document.addEventListener('click', (e) => {
                    if (!dropdown.contains(e.target)) {
                        closeMenu();
                    }
                });
            });

            // --- 2. Live Search ---
            const searchInput = document.getElementById('quizSearchInput');
            let timeout = null;

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    clearTimeout(timeout);
                    const icon = this.parentElement.querySelector('.fa-search');
                    icon.classList.add('text-[#5454FF]', 'animate-pulse');

                    timeout = setTimeout(() => {
                        const searchTerm = e.target.value.toLowerCase();
                        const categories = document.querySelectorAll('.category-section');
                        let anyResultFound = false;

                        categories.forEach(section => {
                            const cards = section.querySelectorAll('.quiz-card-wrapper');
                            let matchInCategory = false;

                            cards.forEach(card => {
                                const title = card.querySelector('.quiz-title').innerText.toLowerCase();
                                if (title.includes(searchTerm)) {
                                    card.classList.remove('hidden');
                                    card.classList.add('animate__animated', 'animate__fadeIn');
                                    matchInCategory = true;
                                    anyResultFound = true;
                                } else {
                                    card.classList.add('hidden');
                                }
                            });
                            section.style.display = matchInCategory ? 'block' : 'none';
                        });

                        const noResults = document.getElementById('noResults');
                        const quizContainer = document.getElementById('quizContainer');

                        if(noResults && quizContainer) {
                            if (!anyResultFound) {
                                quizContainer.classList.add('hidden');
                                noResults.classList.remove('hidden');
                                noResults.classList.add('flex');
                            } else {
                                quizContainer.classList.remove('hidden');
                                noResults.classList.add('hidden');
                                noResults.classList.remove('flex');
                            }
                        }
                        icon.classList.remove('animate-pulse');
                    }, 300);
                });
            }

            // --- 3. Delete Confirmation & Toast ---
            window.confirmDelete = function(id, title) {
                Swal.fire({
                    title: 'Hapus Kuis?',
                    html: `Anda yakin ingin menghapus <b>"${title}"</b>?<br><span class="text-sm text-gray-400">Tindakan ini tidak dapat dibatalkan.</span>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#F43F5E',
                    cancelButtonColor: '#94A3B8',
                    confirmButtonText: '<i class="fas fa-trash mr-2"></i>Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true,
                    background: '#fff',
                    showClass: { popup: 'animate__animated animate__zoomIn animate__faster' },
                    hideClass: { popup: 'animate__animated animate__zoomOut animate__faster' },
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return new Promise((resolve) => {
                            setTimeout(() => {
                                document.getElementById('delete-form-' + id).submit();
                                resolve();
                            }, 300);
                        });
                    },
                    customClass: {
                        popup: 'rounded-[32px] p-8 shadow-2xl border border-gray-100',
                        title: 'text-2xl font-black text-gray-800',
                        htmlContainer: 'text-gray-500',
                        confirmButton: 'rounded-xl px-8 py-3 font-bold text-md shadow-lg shadow-rose-200',
                        cancelButton: 'rounded-xl px-8 py-3 font-bold text-md hover:bg-gray-100'
                    }
                });
            }

            @if(session('success'))
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                })

                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}",
                    background: '#fff',
                    color: '#1f2937',
                    iconColor: '#10B981',
                    customClass: {
                        popup: 'rounded-[20px] shadow-xl border border-emerald-100 m-4'
                    }
                })
            @endif
        });
    </script>

    <style>
        @keyframes shine { 100% { transform: translateX(100%); } }
        .animate-shine { animation: shine 2s infinite; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush
@endsection
