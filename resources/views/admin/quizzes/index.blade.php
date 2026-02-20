@extends('layouts.admin')

@section('content')

    {{-- WRAPPER UTAMA --}}
    <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]">

        {{-- Header Mobile --}}
        <header class="md:hidden bg-white/90 backdrop-blur-sm border-b border-gray-100 p-4 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="mobileMenuBtn" class="text-gray-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <span class="font-extrabold text-gray-900">Daftar Kuis Admin</span>
            </div>
        </header>

        {{-- KONTEN UTAMA --}}
        <main class="w-full p-6 md:p-10">



            {{-- HEADER & TOMBOL AKSI --}}
            <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6 w-full">
                <div>
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Daftar Kuis</h1>
                    <p class="text-gray-500 mt-3 text-lg font-medium">Panel Admin: Kelola semua kuis dari seluruh pengajar.</p>
                </div>


            </div>

            {{-- SEARCH BAR --}}
            <form action="{{ route('quizzes.index') }}" method="GET" class="mb-12 bg-white p-3 rounded-2xl border border-gray-100 shadow-sm w-full">
                <div class="flex items-center px-6 bg-[#F8F9FD] rounded-xl h-14 w-full">
                    <i class="fas fa-search text-gray-400 mr-4 text-xl"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul kuis..." class="bg-transparent border-none focus:ring-0 text-lg font-medium w-full text-gray-700 placeholder-gray-400">
                </div>
            </form>

            {{-- LOOPING KATEGORI --}}
            <div class="space-y-12 w-full">
                @forelse($categories_with_quizzes as $cat)
                    @if($cat->quizzes->count() > 0)
                    <div id="category-{{ $cat->id }}" class="w-full scroll-mt-32 transition-all duration-1000">

                        {{-- Judul Kategori --}}
                        <div class="flex items-center gap-4 mb-6 pb-4 border-b border-gray-200">
                            <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                                <i class="fas {{ $cat->icon ?? 'fa-book' }}"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800">{{ $cat->name }}</h2>
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">{{ $cat->quizzes->count() }} Kuis</span>
                        </div>

                        {{-- GRID KUIS --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 w-full">
                            @foreach($cat->quizzes as $quiz)
                                @php
                                    // SINKRONISASI STATUS
                                    $currentStatus = $quiz->quiz_status ?? 'Draft';

                                    $borderLeftClass = match($currentStatus) {
                                        'Aktif', 'active' => 'border-emerald-500',
                                        'Draft', 'draft' => 'border-amber-500',
                                        default => 'border-indigo-500',
                                    };

                                    $badgeClass = match($currentStatus) {
                                        'Aktif', 'active' => 'bg-emerald-100 text-emerald-700',
                                        'Draft', 'draft' => 'bg-amber-100 text-amber-700',
                                        default => 'bg-indigo-100 text-indigo-700',
                                    };
                                @endphp

                                <div class="bg-white rounded-[24px] p-7 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between min-h-[300px] relative overflow-hidden border-l-[6px] {{ $borderLeftClass }}">
                                    <div>
                                        <div class="flex justify-between items-start mb-5">
                                            <span class="px-3 py-1 rounded-lg bg-gray-50 text-gray-500 text-[10px] font-bold uppercase tracking-wider border border-gray-100">
                                                ID: {{ $quiz->id }}
                                            </span>
                                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide {{ $badgeClass }}">
                                                {{ $currentStatus }}
                                            </span>
                                        </div>

                                        {{-- Nama Kuis (Disesuaikan ke quiz_name) --}}
                                        <h3 class="text-xl font-extrabold text-gray-900 mb-2 leading-tight group-hover:text-[#5454FF] transition-colors line-clamp-2">
                                            {{ $quiz->quiz_name }}
                                        </h3>

                                        {{-- Nama Pembuat (Admin View) --}}
                                        <p class="text-xs text-indigo-600 font-semibold mb-4 italic">
                                            Oleh: {{ $quiz->user->name ?? 'Admin' }}
                                        </p>

                                        {{-- Meta Info (Disesuaikan ke kolom baru) --}}
                                        <div class="flex items-center gap-4 text-xs text-gray-500 font-medium mb-6">
                                            <div class="flex items-center gap-1">
                                                <i class="far fa-clock"></i>
                                                <span>60m</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-list-ol"></i>
                                                <span>{{ $quiz->question_count }} Soal</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <i class="fas fa-redo"></i>
                                                <span>{{ $quiz->retry }}x</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Footer Card --}}
                                    <div class="pt-5 border-t border-gray-50 flex justify-between items-center mt-auto">
                                        <a href="{{ route('quizzes.show', $quiz->id) }}" class="px-5 py-2.5 rounded-xl bg-[#5454FF] text-white font-bold text-sm hover:bg-[#4343CC] transition shadow-md">
                                            Detail & Soal
                                        </a>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                        <i class="fas fa-folder-open text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-gray-900 font-bold text-lg">Belum ada Kuis</h3>
                        <p class="text-gray-500">Kuis yang dibuat oleh semua pengajar akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

        </main>
    </div>

    @push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id, title) {
            Swal.fire({
                title: 'Hapus Kuis?',
                text: "Admin: Anda akan menghapus kuis '" + title + "' secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-[20px]',
                    confirmButton: 'rounded-xl',
                    cancelButton: 'rounded-xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
        // Notifikasi Berhasil (Sukses)
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#5454FF',
                confirmButtonText: 'Mantap',
                customClass: {
                    popup: 'rounded-[32px]',
                    confirmButton: 'rounded-xl px-10 py-3 font-bold'
                }
            });
        @endif

        // Notifikasi Warning
        @if(session('warning'))
            Swal.fire({
                title: 'Perhatian!',
                text: "{{ session('warning') }}",
                icon: 'warning',
                confirmButtonColor: '#F59E0B',
                confirmButtonText: 'Cek Kembali',
                customClass: {
                    popup: 'rounded-[32px]',
                    confirmButton: 'rounded-xl px-10 py-3 font-bold'
                }
            });
        @endif
    </script>
    @endpush

@endsection
