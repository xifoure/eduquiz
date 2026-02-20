@extends('layouts.organization')

@section('content')
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:hidden transition-opacity opacity-0"></div>

    <div class="flex-1 flex flex-col h-screen overflow-y-auto bg-gray-50">
        <div class="max-w-3xl mx-auto w-full p-6 md:p-10">

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
                <a href="{{ route('organization.questions.index') }}" class="hover:text-indigo-600 transition">Bank Soal</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="font-bold text-gray-800">Langkah 1: Identitas Paket</span>
            </div>

            <div class="bg-white rounded-[24px] shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-8 border-b border-gray-100 bg-gray-50/50">
                    <h1 class="text-2xl font-extrabold text-gray-900">Buat Bank Soal Baru</h1>
                    <p class="text-gray-500 text-sm mt-1">Isi identitas paket soal sebelum mulai menginput pertanyaan.</p>
                </div>

                <form action="{{ route('organization.questions.store') }}" method="POST" class="p-8 space-y-6">
                    @csrf

                    {{-- NAMA PAKET --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Paket Soal <span class="text-red-500">*</span></label>
                        <input type="text" name="question_bank_name" required placeholder="Contoh: Ujian Akhir Matematika Kelas 12"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- KATEGORI --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                            <select name="category_id" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 bg-white">
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- VISIBILITAS --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Visibilitas</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="visibility" value="public" class="peer sr-only" checked>
                                    <div class="p-3 rounded-xl border border-gray-300 bg-white peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:text-green-700 transition text-center">
                                        <i class="fas fa-globe mb-1 block"></i>
                                        <span class="text-xs font-bold">Public</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="visibility" value="private" class="peer sr-only">
                                    <div class="p-3 rounded-xl border border-gray-300 bg-white peer-checked:bg-gray-100 peer-checked:border-gray-500 peer-checked:text-gray-700 transition text-center">
                                        <i class="fas fa-lock mb-1 block"></i>
                                        <span class="text-xs font-bold">Private</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3" placeholder="Deskripsi singkat..."
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 transition"></textarea>
                    </div>

                    {{-- FOOTER --}}
                    <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                        <a href="{{ route('organization.questions.index') }}" class="px-6 py-3 rounded-xl font-bold text-gray-500 hover:bg-gray-100 transition">Batal</a>
                        <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                            Buat & Lanjut Isi Soal <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

