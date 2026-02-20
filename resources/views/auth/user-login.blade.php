@extends('layouts.guest')

@section('content')
    <div class="w-full flex flex-col items-center md:py-32">
        <div class="w-10 h-10 flex justify-center items-center bg-blue-primary text-white text-2xl font-semibold rounded-md">E</div>
        <h1 class="text-center md:text-2xl font-semibold pt-2">EduQuiz</h1>
        <p class="text-center text-sm pt-1">Levelup your knowledge with us</p>

                {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div class="w-full mt-4 flex items-center p-4 mb-4 text-green-800 rounded-xl bg-green-50 border border-green-200 shadow-sm" role="alert">
                {{-- Icon Check SVG --}}
                <svg class="flex-shrink-0 w-5 h-5 mr-3 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <div class="text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{-- OPTION --}}
        <form action="{{ route('login') }}" method="POST" class="w-full flex flex-col space-y-5 pt-10">
            @csrf
            {{-- SINGLE GROUP INPUT : EMAIL --}}
            <div id="input-group">
                <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Alamat Email</label>
                <input id="email" type="email" name="email" :value="old('email')" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 px-4" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            {{-- SINGLE GROUP INPUT : PASSWORD --}}
            <div id="input-group">
                <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
                <input id="password" type="password" name="password" :value="old('password')" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 px-4" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            {{-- SUBMIT BUTTON --}}
            <div class="pt-2">
                <button type="submit" class="w-full bg-blue-primary hover:bg-blue-500 text-white font-bold py-4 px-4 rounded-xl transition duration-300">Login Sekarang</button>
            </div>
            {{-- CONFIRM --}}
            <div class="pt-5">
                <p class="text-center text-sm pt-1">Doesn't have an account? <a href="{{ route('register') }}" class="text-blue-primary hover:underline">Register now</a></p>
            </div>
        </form>
    </div>
@endsection
