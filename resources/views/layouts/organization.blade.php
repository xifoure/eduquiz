<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Dashboard - EduQuiz</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Inter', sans-serif; }
            .custom-scrollbar::-webkit-scrollbar { width: 6px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
        </style>
    @stack('style')
</head>
<body class="bg-[#F8F9FD] text-gray-800 font-sans antialiased">
    <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:hidden transition-opacity opacity-0"></div>

    {{-- START : MAIN CONTENT --}}
    <div class="flex h-screen overflow-hidden">
        @include('partials.organization-sidebar')

        <main class="flex-1 overflow-y-auto custom-scrollbar">
            @yield('content')
        </main>
    </div>
    {{-- END : MAIN CONTENT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('script')
</body>
</html>
