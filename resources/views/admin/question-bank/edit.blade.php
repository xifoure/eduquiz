@extends('layouts.admin')

@section('content')
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:hidden transition-opacity opacity-0">
    </div>

    <div class="flex-1 flex flex-col h-screen overflow-y-auto bg-gray-50">
        <div class="max-w-3xl mx-auto w-full p-6 md:p-10">

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
                <a href="{{ route('admin.bank-soal.index') }}" class="hover:text-indigo-600 transition">Bank Soal</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="font-bold text-gray-800">Edit Identitas</span>
            </div>

            <div class="bg-white rounded-[24px] shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-8 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-extrabold text-gray-900">Edit Informasi Paket</h1>
                        <p class="text-gray-500 text-sm mt-1">Ubah judul, kategori, atau status privasi.</p>
                    </div>
                    {{-- Link Cepat ke Editor Soal --}}
                    <a href="{{ route('admin.bank-soal.show', $questionBank->id) }}"
                        class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg text-sm font-bold hover:bg-indigo-100 transition">
                        <i class="fas fa-edit mr-1"></i> Edit Butir Soal
                    </a>
                </div>

                <form action="{{ route('admin.bank-soal.update', $questionBank->id) }}" method="POST"
                    class="p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- FORM SAMA PERSIS DENGAN CREATE, TAPI ADA VALUE --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Paket Soal</label>
                        <input type="text" name="question_bank_name" required
                            value="{{ old('name', $questionBank->name) }}"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 transition">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                            <select name="category_id" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 bg-white">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ $questionBank->question_category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Visibilitas</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="visibility" value="public" class="peer sr-only"
                                        {{ $questionBank->visibility == 'public' ? 'checked' : '' }}>
                                    <div
                                        class="p-3 rounded-xl border border-gray-300 bg-white peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:text-green-700 transition text-center">
                                        <i class="fas fa-globe mb-1 block"></i> Public
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="visibility" value="private" class="peer sr-only"
                                        {{ $questionBank->visibility == 'private' ? 'checked' : '' }}>
                                    <div
                                        class="p-3 rounded-xl border border-gray-300 bg-white peer-checked:bg-gray-100 peer-checked:border-gray-500 peer-checked:text-gray-700 transition text-center">
                                        <i class="fas fa-lock mb-1 block"></i> Private
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="3"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 transition">{{ old('description', $questionBank->description) }}</textarea>
                    </div>

                    <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                        <a href="{{ route('admin.bank-soal.index') }}"
                            class="px-6 py-3 rounded-xl font-bold text-gray-500 hover:bg-gray-100 transition">Batal</a>
                        <button type="submit"
                            class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
