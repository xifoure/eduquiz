@extends('layouts.admin')

@section('styles')
    <style>
        /* 1. HILANGKAN DEFAULT STYLE BROWSER (Arrow, background, dll) */

        .appearance-none-custom {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }

        /* Memastikan dropdown list tetap memiliki background putih saat dibuka */
        select option {
            background-color: white;
            color: #334155;
            /* slate-700 */
            padding: 10px;
        }

        /* 3. ANIMASI ELEMENT MASUK */
        @keyframes slideUpFade {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-entry {
            animation: slideUpFade 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        /* 4. ROTASI ICON SAAT FOCUS (INTERAKTIF) */
        /* Saat select di-focus, cari sibling icon dan putar */
        .group:focus-within .chevron-icon {
            transform: rotate(180deg);
            color: #2563EB;
            /* Blue-600 */
        }
    </style>
    {{-- DEPENDENSI EKSTERNAL (Pastikan terkoneksi internet) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')
    <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">

        <main class="p-6 md:p-10 max-w-[1600px] mx-auto w-full z-10">

            {{-- HEADER SECTION --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-8 animate-entry"
                style="animation-delay: 0.05s">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800 tracking-tight">Manajemen Bank Soal</h1>
                    <p class="text-slate-500 mt-2 text-base">
                        Pusat kendali materi ujian dan repositori soal.
                    </p>
                </div>

                <a href="{{ route('admin.bank-soal.create') }}"
                    class="group px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/30 transition-all duration-300 flex items-center gap-2 transform active:scale-95">
                    <div
                        class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center group-hover:rotate-90 transition-transform">
                        <i class="fas fa-plus text-[10px] text-white"></i>
                    </div>
                    <span>Buat Master Soal</span>
                </a>
            </div>

            {{-- FILTER BAR (REFINED INTERACTIVE) --}}
            <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-200 mb-8 animate-entry"
                style="animation-delay: 0.1s">
                <form action="{{ route('admin.bank-soal.index') }}" method="GET"
                    class="grid grid-cols-1 md:grid-cols-12 gap-3 p-1">

                    {{-- SEARCH INPUT --}}
                    <div class="md:col-span-4 relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i
                                class="fas fa-search text-slate-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari judul soal..."
                            class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-transparent text-sm font-medium text-slate-700 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300 placeholder-slate-400">
                    </div>

                    {{-- DROPDOWN KATEGORI (FIXED) --}}
                    <div class="md:col-span-3 relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-20">
                            <i
                                class="far fa-folder-open text-slate-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                        </div>

                        <select name="category_id"
                            class="appearance-none-custom w-full pl-11 pr-10 py-3 bg-slate-50 border border-transparent text-sm font-medium text-slate-700 rounded-xl cursor-pointer focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300 relative z-10">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Custom Chevron (Z-Index di bawah select tapi tetap terlihat) --}}
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none z-20">
                            <i
                                class="fas fa-chevron-down text-slate-400 text-[10px] transition-transform duration-300 chevron-icon"></i>
                        </div>
                    </div>

                    {{-- DROPDOWN PEMBUAT (FIXED) --}}
                    <div class="md:col-span-3 relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-20">
                            <i
                                class="far fa-user text-slate-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                        </div>

                        <select name="author_id"
                            class="appearance-none-custom w-full pl-11 pr-10 py-3 bg-slate-50 border border-transparent text-sm font-medium text-slate-700 rounded-xl cursor-pointer focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300 relative z-10">
                            <option value="">Semua Pembuat</option>
                            <option value="{{ Auth::id() }}" class="font-bold text-blue-700">👑 Admin Pusat (Saya)
                            </option>
                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}"
                                    {{ request('author_id') == $author->id ? 'selected' : '' }}>
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>

                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none z-20">
                            <i
                                class="fas fa-chevron-down text-slate-400 text-[10px] transition-transform duration-300 chevron-icon"></i>
                        </div>
                    </div>

                    {{-- TOMBOL FILTER --}}
                    <button type="submit"
                        class="md:col-span-2 w-full py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-all shadow-md shadow-blue-200 flex items-center justify-center gap-2 active:scale-95">
                        <i class="fas fa-filter text-[10px]"></i> Terapkan
                    </button>
                </form>
            </div>

            {{-- CARD GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($questionBanks as $index => $bank)
                    <div class="animate-entry group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:-translate-y-1 transition-all duration-300 relative flex flex-col h-full overflow-hidden"
                        style="animation-delay: {{ $index * 0.1 + 0.2 }}s">

                        {{-- Top Accent Line (Blue Gradient) --}}
                        <div
                            class="h-1 w-full bg-gradient-to-r from-slate-100 via-slate-200 to-slate-100 group-hover:from-blue-500 group-hover:via-cyan-400 group-hover:to-blue-500 transition-all duration-500">
                        </div>

                        <div class="p-6 flex flex-col h-full">
                            {{-- Card Header --}}
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-slate-50 text-slate-600 font-bold flex items-center justify-center text-sm border border-slate-200 group-hover:bg-blue-50 group-hover:text-blue-600 group-hover:border-blue-100 transition-colors">
                                        {{ substr($bank->author->name ?? 'U', 0, 2) }}
                                    </div>
                                    <div>
                                        <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">
                                            {{ $bank->author_id == Auth::id() ? 'Internal' : 'Mitra' }}
                                        </p>
                                        <p class="text-sm font-bold text-slate-800 truncate max-w-[120px]">
                                            {{ $bank->author->name }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Status Pill --}}
                                @if ($bank->visibility == 'public')
                                    <span
                                        class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold border border-emerald-100 flex items-center gap-1">
                                        <i class="fas fa-globe"></i> Public
                                    </span>
                                @else
                                    <span
                                        class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold border border-slate-200 flex items-center gap-1">
                                        <i class="fas fa-lock"></i> Private
                                    </span>
                                @endif
                            </div>

                            {{-- Card Content --}}
                            <div class="flex-1 mb-4">
                                <div class="mb-2">
                                    <span
                                        class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600">
                                        {{ $bank->category->name ?? 'Umum' }}
                                    </span>
                                </div>
                                <h3
                                    class="text-lg font-bold text-slate-900 leading-tight mb-2 group-hover:text-blue-600 transition-colors">
                                    {{ $bank->name }}
                                </h3>
                                <p class="text-sm text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $bank->description ?? 'Tidak ada deskripsi rinci.' }}
                                </p>
                            </div>

                            {{-- Card Footer Info --}}
                            <div
                                class="pt-4 border-t border-slate-50 flex items-center gap-4 text-xs font-medium text-slate-400">
                                <span class="flex items-center gap-1.5 text-slate-600">
                                    <i class="fas fa-layer-group text-blue-500"></i> {{ $bank->questions_count }} Soal
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <i class="far fa-clock"></i> {{ $bank->created_at->diffForHumans() }}
                                </span>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="grid grid-cols-5 gap-2 mt-4">
                                <a href="{{ route('admin.bank-soal.show', $bank->id) }}"
                                    class="col-span-3 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold text-center hover:bg-blue-600 transition-colors shadow-md group/btn flex items-center justify-center gap-2">
                                    Detail <i
                                        class="fas fa-arrow-right text-[10px] opacity-50 group-hover/btn:opacity-100 group-hover/btn:translate-x-1 transition-all"></i>
                                </a>

                                <a href="{{ route('admin.bank-soal.edit', $bank->id) }}"
                                    class="col-span-1 flex items-center justify-center bg-white border border-slate-200 text-slate-500 rounded-lg hover:border-blue-400 hover:text-blue-600 transition-colors"
                                    title="Edit">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>

                                <button type="button"
                                    onclick="confirmDelete('{{ $bank->id }}', '{{ $bank->name }}')"
                                    class="col-span-1 flex items-center justify-center bg-white border border-slate-200 text-slate-500 rounded-lg hover:border-red-400 hover:text-red-600 transition-colors"
                                    title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>

                            {{-- Form Delete Hidden --}}
                            <form id="delete-form-{{ $bank->id }}"
                                action="{{ route('admin.bank-soal.destroy', $bank->id) }}" method="POST" class="hidden">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    </div>
                @empty
                    {{-- EMPTY STATE --}}
                    <div class="col-span-full animate-entry" style="animation-delay: 0.3s">
                        <div
                            class="flex flex-col items-center justify-center py-20 text-center bg-white rounded-2xl border border-dashed border-slate-300">
                            <div
                                class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-4 animate-pulse">
                                <i class="fas fa-folder-open text-3xl text-blue-400"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900">Belum Ada Bank Soal</h3>
                            <p class="text-slate-500 mt-1 mb-6 max-w-sm mx-auto">
                                Data masih kosong. Silakan buat master soal baru untuk memulai.
                            </p>
                            <a href="{{ route('admin.bank-soal.create') }}"
                                class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                                <i class="fas fa-plus mr-2"></i> Tambah Baru
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            <div class="mt-10 animate-entry" style="animation-delay: 0.5s">
                {{ $questionBanks->withQueryString()->links() }}
            </div>
        </main>
    </div>

    {{-- SCRIPT INTERAKTIVITAS --}}
    <script>
        // 1. SweetAlert untuk Hapus (Tema Biru/Merah)
        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Data?',
                text: "Anda akan menghapus bank soal: " + name,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626', // Red-600
                cancelButtonColor: '#F1F5F9', // Slate-100
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    title: 'text-xl font-bold text-slate-800',
                    popup: 'rounded-2xl',
                    confirmButton: 'px-6 py-2.5 rounded-xl font-bold shadow-md',
                    cancelButton: 'px-6 py-2.5 rounded-xl font-bold text-slate-600 hover:bg-slate-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang menghapus data',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }

        // 2. Toast Notification (Tema Biru)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif
    </script>
@endsection
