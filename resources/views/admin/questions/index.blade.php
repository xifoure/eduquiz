@extends('layouts.admin')

@push('style')
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #5454FF; border-radius: 10px; }
</style>
@endpush

@section('content')
    <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">

        {{-- HEADER --}}
        <header class="w-full py-5 px-6 md:px-10 flex items-center justify-between bg-white/90 backdrop-blur-sm sticky top-0 z-30 border-b border-gray-100">
            <div class="flex items-center gap-4">
                <button id="mobileMenuBtn" class="md:hidden text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div>
                    <h2 class="text-xl md:text-2xl font-extrabold italic text-gray-900">Bank Soal</h2>
                    <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest">
                        Manajemen Soal Organisasi
                    </p>
                </div>
            </div>

            {{-- PROFILE --}}
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-gray-400 font-bold uppercase">ORGANIZATION</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-[#5454FF] to-[#8080FF]
                            text-white flex items-center justify-center font-bold">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
            </div>
        </header>

        <main class="p-6 md:p-10 max-w-7xl mx-auto w-full">

            {{-- HEADER ACTION --}}
            <div class="flex flex-col md:flex-row justify-between gap-6 mb-10">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900">Daftar Bank Soal</h1>
                    <p class="text-gray-500 mt-2 font-medium">Kelola, edit, dan susun soal untuk kuis organisasi.</p>
                </div>

                @role('organization')
                    <a href="{{ route('questions.create') }}" class="flex items-center gap-2 px-6 py-3 bg-[#5454FF] text-white rounded-xl font-bold text-sm shadow hover:bg-indigo-700">
                        <i class="fas fa-plus"></i> Tambah Bank Soal
                    </a>
                @endrole
            </div>

            {{-- DAFTAR BANK SOAL --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($questionBanks as $questionBank)
                    <a href="{{ route('questions.show', $questionBank->id) }}" class="relative bg-gradient-to-br from-blue-100 to-white rounded-[28px] p-6 border border-indigo-200 shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col h-full">
                        <div class="flex items-start justify-between mb-5">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center bg-indigo-500 text-white text-2xl shadow-md border-2 border-white transform group-hover:scale-110 transition-transform">
                                <i class="fas fa-database text-base"></i>
                            </div>
                            @if ($questionBank->questions_count == 0)
                                <div class="px-3 py-1.5 rounded-full bg-red-100 border border-gray-100 shadow-sm">
                                    <span class="text-xs font-black text-red-500">Soal belum diinput</span>
                                </div>
                            @else
                                <div class="px-3 py-1.5 rounded-full bg-indigo-100 border border-gray-100 shadow-sm">
                                    <span class="text-xs font-black text-indigo-500">Sudah diinput</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-black text-gray-900 mb-2 leading-tight">{{ $questionBank->name }}</h3>
                            <p class="text-xs font-medium text-gray-500 leading-relaxed line-clamp-2">{{ $questionBank->questions_count }} Soal</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $questionBanks->links() }}
            </div>

        </main>
    </div>
@endsection

@push('script')
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Soal?',
                text: 'Soal akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endpush
