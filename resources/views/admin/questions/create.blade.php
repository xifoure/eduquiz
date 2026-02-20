@extends('layouts.organization')

@section('content')
    {{-- Wrapper Scroll --}}
    <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar bg-[#F8F9FD]">

        <div class="w-full p-6 md:p-10 pb-20">

            {{-- Breadcrumb --}}
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                <a href="{{ route('questions.index') }}" class="hover:text-indigo-600">Bank Soal</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="font-bold text-gray-800">Generate Bank Soal</span>
            </div>

            <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm max-w-4xl mx-auto">

                <div class="mb-8 border-b border-gray-100 pb-6">
                    <h1 class="text-2xl font-extrabold text-gray-900">Bank Soal</h1>
                    <p class="text-gray-500">Kelompokkan soal untuk setiap kuis Anda</p>
                </div>

                <form action="{{ route('questions.store') }}" method="POST">
                    @csrf

                    {{-- BAGIAN 1: INFO BANK SOAL --}}
                    <div class="space-y-6 mb-10">
                        <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-gray-900 text-white text-xs flex items-center justify-center">1</span>
                            Informasi Dasar
                        </h3>
                        {{-- NAMA BANK SOAL --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Bank Soal</label>
                            <input type="text" name="question_bank_name" required placeholder="Contoh: Soal Kuis IPA Kelas X"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 bg-gray-50 focus:bg-white transition shadow-sm">
                        </div>
                    </div>

                    {{-- BAGIAN 2: KONFIGURASI GENERATOR --}}
                    <div class="bg-indigo-50 p-6 rounded-2xl border border-indigo-100 space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs flex items-center justify-center font-bold">
                                2</div>
                            <h3 class="font-bold text-indigo-900 text-lg">Soal</h3>
                        </div>

                        {{--  --}}
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="mt-10 flex justify-end gap-4 border-t border-gray-50 pt-6">
                        <a href="{{ route('questions.index') }}"
                            class="px-6 py-3 rounded-xl font-bold text-gray-500 hover:bg-gray-50 transition">Batal</a>
                        <button type="submit"
                            class="px-8 py-3 bg-[#5454FF] text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-[#4343CC] transform hover:-translate-y-1 transition flex items-center gap-2">
                            <i class="fas fa-magic"></i> Generate Bank Soal
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
