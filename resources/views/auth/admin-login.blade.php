<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center py-6 sm:py-24 bg-[#f8f7f2] bg-no-repeat bg-center bg-[length:80%]"
        style="background-image: url('{{ asset('images/BG-Login.png') }}');">
        <div
            class="w-full sm:max-w-md mt-6 px-10 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-3xl border border-gray-100">
            <div class="py-6 px-4">
                <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Admin EduQuiz Login</h2>
                @if (session('success'))
                    <div
                        class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-2xl text-center font-bold shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Alamat Email</label>
                        <input id="email"
                            class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 px-4"
                            type="email" name="email" :value="old('email')" required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
                        <div class="relative">
                            <input id="password"
                                class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3 px-4 pr-12"
                                type="password" name="password" required />

                            <button type="button" onclick="togglePassword('password', 'eye-icon')"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-indigo-600">
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="block mb-6">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                name="remember">
                            <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
                        </label>
                    </div>

                    <div class="flex flex-col items-center gap-4">
                        <button type="submit"
                            class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-4 px-4 rounded-2xl transition duration-300 shadow-lg shadow-yellow-200">
                            Login Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Ubah warna ikon saat password terlihat
                eyeIcon.classList.add('text-indigo-600');
            } else {
                passwordInput.type = 'password';
                // Kembalikan warna ikon saat password disembunyikan
                eyeIcon.classList.remove('text-indigo-600');
            }
        }
    </script>
</body>

</html>
