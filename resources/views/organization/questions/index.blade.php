@extends('layouts.organization')

@section('content')
<div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar bg-[#F8F9FD]">

    <main class="p-6 md:p-10 max-w-7xl mx-auto w-full space-y-12">

        {{-- ================================================================= --}}
        {{-- HEADER & SEARCH --}}
        {{-- ================================================================= --}}
        <div class="flex flex-col md:flex-row justify-between items-end gap-6 bg-white p-6 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden">
            {{-- Hiasan Background --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-full -mr-8 -mt-8 opacity-50"></div>

            <div class="relative z-10">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                    <span class="bg-indigo-100 text-indigo-600 p-2 rounded-xl text-2xl"><i class="fas fa-book-open"></i></span>
                    Perpustakaan Soal
                </h1>
                <p class="text-gray-500 mt-2 font-medium ml-1">Kelola materi ujian organisasi Anda atau cari referensi publik.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto relative z-10">
                {{-- Form Pencarian --}}
                <form action="{{ route('organization.questions.index') }}" method="GET" class="relative flex-1 sm:w-72">
                    <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul soal..."
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition shadow-sm font-medium text-sm">
                </form>

                {{-- Tombol Buat Baru --}}
                <a href="{{ route('organization.questions.create') }}"
                   class="flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition transform hover:-translate-y-1 whitespace-nowrap">
                    <i class="fas fa-plus"></i> <span>Buat Paket</span>
                </a>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- SECTION 1: KOLEKSI SAYA (FULL ACCESS) --}}
        {{-- ================================================================= --}}
        <div>
            <div class="flex items-center gap-3 mb-6 px-2">
                <div class="h-8 w-1.5 bg-indigo-600 rounded-full"></div>
                <h2 class="text-xl font-bold text-gray-800">Koleksi Saya</h2>
                <span class="px-2.5 py-0.5 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-md border border-indigo-100">
                    {{ $myBanks->total() }} Paket
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($myBanks as $bank)
                    <div class="group bg-white rounded-[24px] p-6 border border-gray-100 shadow-sm hover:shadow-xl hover:border-indigo-100 transition-all duration-300 flex flex-col h-full relative overflow-hidden">

                        {{-- Header Card --}}
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <span class="px-3 py-1 text-[10px] font-black uppercase tracking-wider rounded-full bg-blue-50 text-blue-600 border border-blue-100">
                                {{ $bank->category->name ?? 'Umum' }}
                            </span>
                            @if($bank->visibility == 'private')
                                <span class="text-gray-400 bg-gray-50 px-2 py-1 rounded-lg text-xs font-medium border border-gray-200 flex items-center gap-1">
                                    <i class="fas fa-lock text-[10px]"></i> Private
                                </span>
                            @else
                                <span class="text-green-600 bg-green-50 px-2 py-1 rounded-lg text-xs font-medium border border-green-100 flex items-center gap-1">
                                    <i class="fas fa-globe text-[10px]"></i> Public
                                </span>
                            @endif
                        </div>

                        {{-- Body --}}
                        <div class="flex-1 relative z-10">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors line-clamp-2 cursor-pointer" title="{{ $bank->name }}">
                                {{ $bank->name }}
                            </h3>
                            <p class="text-sm text-gray-400 line-clamp-2 mb-4 h-10 leading-relaxed">
                                {{ $bank->description ?? 'Tidak ada deskripsi tambahan.' }}
                            </p>
                        </div>

                        {{-- Stats --}}
                        <div class="flex items-center gap-3 text-xs font-bold text-gray-500 mb-6 border-t border-gray-50 pt-4">
                            <div class="flex items-center gap-1.5 bg-gray-50 px-2.5 py-1.5 rounded-md">
                                <i class="fas fa-list-ol text-indigo-400"></i> {{ $bank->questions_count }} Soal
                            </div>
                            <div class="flex items-center gap-1.5 text-gray-400">
                                <i class="far fa-clock"></i> {{ $bank->created_at->diffForHumans(null, true) }}
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-2 relative z-10">
                            <a href="{{ route('organization.questions.show', $bank->id) }}"
                               class="flex-1 py-2.5 bg-indigo-600 text-white rounded-xl text-center text-sm font-bold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition active:scale-95 flex items-center justify-center gap-2">
                                <i class="fas fa-pen-to-square"></i> Kelola
                            </a>

                            <a href="{{ route('organization.questions.edit', $bank->id) }}"
                               class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-gray-500 hover:text-indigo-600 border border-gray-200 hover:border-indigo-300 transition shadow-sm" title="Edit Info">
                                <i class="fas fa-cog"></i>
                            </a>

                            {{-- Tombol Hapus dengan SweetAlert --}}
                            <button onclick="confirmDelete('{{ $bank->id }}', '{{ $bank->name }}')"
                                    class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-gray-400 hover:text-red-600 border border-gray-200 hover:border-red-200 hover:bg-red-50 transition shadow-sm" title="Hapus Paket">
                                <i class="fas fa-trash-alt"></i>
                            </button>

                            {{-- Form Hapus Tersembunyi --}}
                            <form id="delete-form-{{ $bank->id }}" action="{{ route('organization.questions.destroy', $bank->id) }}" method="POST" class="hidden">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center border-2 border-dashed border-gray-200 rounded-[2rem] bg-white">
                        <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4 text-indigo-300 text-3xl">
                            <i class="fas fa-folder-plus"></i>
                        </div>
                        <h3 class="text-gray-900 font-bold text-lg">Belum ada paket soal</h3>
                        <p class="text-gray-500 text-sm mb-6 max-w-xs mx-auto">Mulai buat bank soal pertama Anda untuk digunakan dalam ujian.</p>
                        <a href="{{ route('organization.questions.create') }}" class="inline-flex items-center gap-2 text-indigo-600 font-bold hover:text-indigo-800 transition">
                            Buat Paket Baru <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $myBanks->appends(['search' => request('search')])->links() }}
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- SECTION 2: JELAJAH PUBLIK (VIEW ONLY) --}}
        {{-- ================================================================= --}}
        <div class="pt-10 border-t-2 border-dashed border-gray-200">
            <div class="flex items-center gap-3 mb-6 px-2">
                <div class="h-8 w-1.5 bg-green-500 rounded-full"></div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Jelajah Publik</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Referensi soal dari Admin Pusat & Organisasi lain.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($publicBanks as $bank)
                    <div class="bg-white rounded-[24px] p-6 border border-gray-200 shadow-sm hover:shadow-lg transition-all flex flex-col h-full hover:border-green-300 group">

                        {{-- Info Pemilik --}}
                        <div class="flex items-center gap-3 mb-4 pb-4 border-b border-gray-50">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center font-bold text-sm text-gray-600 border-2 border-white shadow-sm">
                                {{ substr($bank->author->name ?? '?', 0, 2) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate">{{ $bank->author->name ?? 'Unknown' }}</p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide font-bold">
                                    {{ $bank->author->hasRole('admin') ? '👑 Admin Pusat' : '🏢 Organisasi' }}
                                </p>
                            </div>
                            <span class="px-2 py-1 bg-green-50 text-green-600 text-[10px] font-bold rounded border border-green-100">PUBLIC</span>
                        </div>

                        <div class="flex-1">
                            <span class="text-[10px] font-bold text-gray-500 uppercase bg-gray-100 px-2 py-1 rounded">{{ $bank->category->name }}</span>
                            <h3 class="text-lg font-bold text-gray-800 mb-2 mt-3 leading-tight group-hover:text-green-600 transition-colors">
                                {{ $bank->name }}
                            </h3>
                            <div class="flex items-center gap-2 text-xs text-gray-500 mt-2">
                                <i class="fas fa-layer-group text-gray-300"></i> {{ $bank->questions_count }} Butir Soal
                            </div>
                        </div>

                        {{-- Action: Lihat & Copy --}}
                        <div class="mt-6 pt-4 border-t border-gray-50 flex gap-2">
                            {{-- Lihat --}}
                            <a href="{{ route('organization.questions.show', $bank->id) }}"
                               class="flex-1 py-2.5 bg-gray-50 text-gray-600 hover:bg-gray-800 hover:text-white rounded-xl text-center text-sm font-bold transition flex items-center justify-center gap-2">
                                <i class="fas fa-eye"></i> Lihat
                            </a>

                            {{-- Tombol Copy dengan SweetAlert --}}
                            <button onclick="confirmCopy('{{ $bank->id }}', '{{ $bank->name }}')"
                                    class="w-full py-2.5 bg-green-50 text-green-600 hover:bg-green-600 hover:text-white rounded-xl text-center text-sm font-bold transition flex items-center justify-center gap-2 border border-green-100 flex-1">
                                <i class="fas fa-copy"></i> Salin
                            </button>

                            {{-- Form Copy Tersembunyi --}}
                            <form id="copy-form-{{ $bank->id }}" action="{{ route('organization.questions.duplicate', $bank->id) }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center bg-gray-50 rounded-2xl border border-gray-100">
                        <p class="text-gray-400 font-medium text-sm">Belum ada bank soal publik.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-8">{{ $publicBanks->appends(['search' => request('search')])->links() }}</div>
        </div>

    </main>
</div>

{{-- SCRIPT SWEETALERT --}}
<script>
    // Konfirmasi Hapus
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Paket Soal?',
            text: "Anda akan menghapus '" + name + "' beserta seluruh soal di dalamnya. Tindakan ini tidak dapat dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444', // Red 500
            cancelButtonColor: '#6B7280', // Gray 500
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl px-4 py-2',
                cancelButton: 'rounded-xl px-4 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }

    // Konfirmasi Copy
    function confirmCopy(id, name) {
        Swal.fire({
            title: 'Salin Bank Soal?',
            text: "Paket '" + name + "' akan diduplikasi ke dalam Koleksi Saya. Anda bisa mengeditnya nanti.",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#10B981', // Green 500
            cancelButtonColor: '#6B7280', // Gray 500
            confirmButtonText: 'Ya, Salin!',
            cancelButtonText: 'Batal',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl px-4 py-2',
                cancelButton: 'rounded-xl px-4 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('copy-form-' + id).submit();
            }
        })
    }

    // Notifikasi Sukses dari Session Laravel
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
            background: '#ECFDF5', // Green 50
            color: '#065F46' // Green 900
        });
    @endif

    // Notifikasi Error dari Session Laravel
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{{ session('error') }}",
            confirmButtonColor: '#EF4444',
        });
    @endif
</script>
@endsection
