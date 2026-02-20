@extends('layouts.organization')

@section('content')
<div class="flex-1 flex flex-col h-screen overflow-y-auto bg-[#F8F9FD]">
    <div class="max-w-3xl mx-auto w-full p-6 md:p-10">

        <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-900">Edit Informasi Bank Soal</h1>
                    <p class="text-gray-500 text-sm mt-1">Perbarui detail wadah soal.</p>
                </div>
            </div>

            {{-- Perhatikan route menggunakan parameter ID --}}
            <form action="{{ route('organization.questions.update', $questionBank->id) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                {{-- NAMA PAKET --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Paket Soal</label>
                    <input type="text" name="question_bank_name" required value="{{ old('question_bank_name', $questionBank->name) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 bg-gray-50 focus:bg-white transition">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- KATEGORI --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                        <div class="relative">
                            <select name="category_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 bg-gray-50 focus:bg-white appearance-none">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $questionBank->question_category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- VISIBILITAS --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Visibilitas</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="visibility" value="private" class="peer sr-only" {{ $questionBank->visibility == 'private' ? 'checked' : '' }}>
                                <div class="p-3 rounded-xl border border-gray-200 bg-gray-50 peer-checked:bg-indigo-50 peer-checked:border-indigo-500 peer-checked:text-indigo-700 transition text-center">
                                    <i class="fas fa-lock mb-1 block"></i>
                                    <span class="text-xs font-bold">Private</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="visibility" value="public" class="peer sr-only" {{ $questionBank->visibility == 'public' ? 'checked' : '' }}>
                                <div class="p-3 rounded-xl border border-gray-200 bg-gray-50 peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:text-green-700 transition text-center">
                                    <i class="fas fa-globe mb-1 block"></i>
                                    <span class="text-xs font-bold">Public</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 bg-gray-50 focus:bg-white transition">{{ old('description', $questionBank->description) }}</textarea>
                </div>

                <div class="pt-6 border-t border-gray-50 flex justify-end gap-3">
                    <a href="{{ route('organization.questions.index') }}" class="px-6 py-3 rounded-xl font-bold text-gray-500 hover:bg-gray-100 transition">Batal</a>
                    <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
