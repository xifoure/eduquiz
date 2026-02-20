@extends('errors::layout')

@section('content')
    <img src="{{ asset('assets/images/errors/429.svg') }}" alt="" class="max-w-xs" />
    <p class="md:text-lg lg:text-xl pt-3">Terlalu Banyak Permintaan</p>
    {{-- LOGIN BTN --}}
    <div class="pt-5">
        <button onclick="window.history.back()" class="flex items-center space-x-2 text-sm transition-all duration-200 text-blue-600 font-semibold bg-blue-500 bg-opacity-20 hover:bg-opacity-50 border border-blue-500 rounded-full pl-4 p-0.5 md:px-2 lg:pr-0.5 lg:pl-6 md:pl-6">
            <span>Ke halaman sebelumnya</span>
            <div class="w-8 h-8 md:w-10 md:h-10 flex justify-center items-center rounded-full bg-white">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" /></svg>
            </div>
        </button>
    </div>
    <a href="/" class="text-sm text-center text-blue-500 hover:underline pt-5">Ke Halaman Beranda</a>
@endsection
