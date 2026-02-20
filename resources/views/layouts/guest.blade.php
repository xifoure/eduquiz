<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('style')
    </head>
    <body class="antialiased h-screen">
        <div class="w-full h-full grid grid-cols-1 lg:grid-cols-5 gap-5">
            {{-- LEFT --}}
            <div class="fixed top-0 w-2/5 h-screen hidden lg:flex lg:col-span-2 max-h-screen p-5">
                <div class="w-full h-full rounded-xl overflow-hidden">
                    <img src="{{ asset('assets/images/auth-rect.svg') }}" alt="" class="w-full h-full object-cover" />
                </div>
                <div class="absolute inset-0 flex flex-col justify-end items-start text-white p-10 md:p-14">
                    <h1 class="md:text-2xl font-semibold pt-2">Built for Classroom Learning</h1>
                    <p class="text-sm pt-1">Create and manage quizzes designer for teacher and students</p>
                </div>
            </div>
            <div class="w-full lg:col-span-3 lg:col-start-3 flex justify-center items-center">
                <div class="w-full max-w-sm mx-auto">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    @stack('script')
</body>
</html>
