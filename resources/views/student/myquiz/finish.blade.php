<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full text-center">

        {{-- Ikon Piala --}}
        <div class="mb-6 flex justify-center">
            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-trophy text-4xl text-yellow-500"></i>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">Quiz Completed!</h1>
        <p class="text-gray-500 mb-8">Terima kasih telah mengerjakan kuis ini.</p>

        {{-- Skor Akhir --}}
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-6 mb-8">
            <span class="text-sm font-semibold text-blue-600 uppercase tracking-wider">Nilai Akhir Anda</span>
            <div class="text-6xl font-extrabold text-blue-600 mt-2">
                {{ $score }}
            </div>
        </div>

        {{-- Tombol Kembali --}}
        <a href="{{ route('student.myquiz') }}" class="block w-full py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-blue-600/30">
            Kembali ke Daftar Kuis
        </a>

    </div>

    {{-- FontAwesome untuk Ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
