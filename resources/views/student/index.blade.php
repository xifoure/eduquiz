@extends('layouts.student')

@section('content')
    {{-- WRAPPER UTAMA --}}
    <div class="w-full pb-20">

        {{-- ========== KONDISI 1: DASHBOARD AKTIF (SUDAH BERGABUNG) ========== --}}
        @if ($state == 'dashboard')
            <div class="space-y-4 p-4">

                {{-- JUMBOTROON DASHBOARD --}}
                <header class="w-full max-w-screen-lg mx-auto bg-blue-light-primary text-white rounded-xl p-5 md:p-8 lg:p-12 relative overflow-hidden shadow-lg">
                    <div class="relative z-10">
                        <h1 class="md:text-2xl font-semibold pt-2">Welcome Back, {{ Auth::user()->name }}! 👋</h1>
                        <div class="pt-5">
                            <h1 class="font-semibold pt-2">Ready for your next quiz?</h1>
                            <p class="text-sm pt-1 opacity-90">You are a member of <span class="font-bold text-yellow-300">{{ $membership->admin->name ?? 'Organization' }}</span></p>
                        </div>
                        <div class="pt-6">
                            <a href="{{ route('student.myquiz') }}" class="inline-block bg-white hover:bg-yellow-50 text-blue-primary font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                                Lihat Kuis Saya
                            </a>
                        </div>
                    </div>
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 h-64 w-64 rounded-full bg-white opacity-10 blur-3xl"></div>
                </header>

                {{-- USER ANALYTICS --}}
                <div class="w-full max-w-screen-lg mx-auto pt-4">
                    <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                        {{-- CARD: Quizzes Completed --}}
                        <div class="w-full bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                            <div class="w-full flex justify-between items-center">
                                <img src="{{ asset('assets/page-icons/time.svg') }}" alt="" class="h-10 w-10 p-2 bg-blue-50 rounded-lg" />
                                <div class="flex items-center space-x-1 text-green-500 bg-green-50 px-2 py-1 rounded-md">
                                    <span class="text-[10px] font-bold">Active</span>
                                </div>
                            </div>
                            <div class="pt-5">
                                <h1 class="font-bold text-2xl text-gray-800 pt-2">{{ $quizCount }}</h1>
                                <p class="text-xs text-gray-400 font-medium">Quizzes Completed</p>
                            </div>
                        </div>

                        {{-- CARD: Total Points --}}
                        <div class="w-full bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                            <div class="w-full flex justify-between items-center">
                                <img src="{{ asset('assets/page-icons/points.svg') }}" alt="" class="h-10 w-10 p-2 bg-yellow-50 rounded-lg" />
                                <div class="flex items-center space-x-1 text-green-500">
                                    <span class="text-xs font-bold">Keep going!</span>
                                </div>
                            </div>
                            <div class="pt-5">
                                <h1 class="font-bold text-2xl text-gray-800 pt-2">{{ number_format($totalScore) }}</h1>
                                <p class="text-xs text-gray-400 font-medium">Total Points</p>
                            </div>
                        </div>

                        {{-- CARD: Average Score --}}
                        <div class="w-full bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                            <div class="w-full flex justify-between items-center">
                                <img src="{{ asset('assets/page-icons/target.svg') }}" alt="" class="h-10 w-10 p-2 bg-red-50 rounded-lg" />
                            </div>
                            <div class="pt-5">
                                <h1 class="font-bold text-2xl text-gray-800 pt-2">{{ $averageScore }}</h1>
                                <p class="text-xs text-gray-400 font-medium">Average Score</p>
                            </div>
                        </div>

                        {{-- CARD: Current Rank --}}
                        <div class="w-full bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
                            <div class="w-full flex justify-between items-center">
                                <img src="{{ asset('assets/page-icons/badge-1.svg') }}" alt="" class="h-10 w-10 p-2 bg-purple-50 rounded-lg" />
                            </div>
                            <div class="pt-5">
                                <h1 class="font-bold text-2xl text-gray-800 pt-2">
                                    {{ $currentRank === '-' ? '-' : '#' . $currentRank }}
                                </h1>
                                <p class="text-xs text-gray-400 font-medium">Current Rank</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RECENT QUIZ & ACHIEVEMENTS (Keeping your layout structure) --}}
                <div class="w-full max-w-screen-lg mx-auto bg-white rounded-xl p-6 border border-gray-100 shadow-sm mt-5">
                    <div class="flex items-center gap-3 border-b border-gray-100 pb-4 mb-4">
                        <div class="h-8 w-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
                            <i class="fas fa-history"></i>
                        </div>
                        <div>
                            <h1 class="font-bold text-lg text-gray-800">Recent Activity</h1>
                            <p class="text-xs text-gray-400">Riwayat aktivitas kuis terakhir</p>
                        </div>
                    </div>

                    @if(isset($recentActivities) && $recentActivities->count() > 0)
                        {{-- TAMPILAN LIST AKTIVITAS --}}
                        <div class="space-y-3">
                            @foreach($recentActivities as $activity)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-transparent hover:border-blue-100 hover:bg-blue-50 transition">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 bg-white rounded-full flex items-center justify-center text-lg shadow-sm border border-gray-100">
                                            🏆
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-sm text-gray-800">{{ $activity->quiz->title ?? 'Quiz' }}</h4>
                                            <p class="text-[10px] text-gray-500">
                                                {{ \Carbon\Carbon::parse($activity->updated_at)->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-lg font-black text-blue-600">{{ $activity->final_score }}</span>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase">SCORE</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- EMPTY STATE --}}
                        <div class="text-center py-10">
                            <div class="inline-block p-4 rounded-full bg-gray-50 mb-3">
                                <img src="{{ asset('assets/page-icons/graph.svg') }}" class="h-12 w-12 opacity-50 grayscale" alt="">
                            </div>
                            <p class="text-sm text-gray-400 font-medium">Belum ada riwayat kuis.</p>
                            <a href="{{ route('student.myquiz') }}" class="text-blue-500 text-xs font-bold hover:underline mt-1 block">Mulai Kuis Sekarang</a>
                        </div>
                    @endif
                </div>

                {{-- START : ACHIEVEMENT --}}
                <div class="w-full max-w-screen-lg mx-auto bg-white rounded-xl p-4 mt-5 shadow-sm border border-gray-100">
                    <div>
                        <h1 class="font-semibold text-xl pt-2">Your Achievement</h1>
                        @php
                            // Hitung badge yang terbuka
                            $unlockedCount = $allBadges->filter(fn($b) => $totalScore >= $b->min_point)->count();
                        @endphp
                        <p class="text-xs pt-1 text-gray-500">
                            You have unlocked <span class="font-bold text-blue-600">{{ $unlockedCount }}</span> of {{ $allBadges->count() }} badges
                        </p>
                    </div>

                    <div class="w-full grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-5 py-4">
                        @foreach($allBadges as $badge)
                            @php
                                // LOGIKA STATUS
                                $isFinished = $totalScore > $badge->max_point;
                                $isActive   = $totalScore >= $badge->min_point && $totalScore <= $badge->max_point;
                                $isLocked   = $totalScore < $badge->min_point;

                                // ROTASI WARNA
                                $colors = ['yellow', 'blue', 'green', 'teal', 'red', 'pink'];
                                $colorName = $colors[($loop->iteration - 1) % count($colors)];

                                // STYLE BERDASARKAN STATUS
                                if ($isActive) {
                                    $cardClass = "bg-{$colorName}-100 border-2 border-{$colorName}-400 ring-2 ring-{$colorName}-50 transform scale-105 shadow-md";
                                    $imgClass = "";
                                    $textClass = "text-gray-900";
                                } elseif ($isFinished) {
                                    $cardClass = "bg-{$colorName}-100 border border-{$colorName}-200";
                                    $imgClass = "";
                                    $textClass = "text-gray-800";
                                } else {
                                    $cardClass = "bg-gray-50 border border-gray-200 border-dashed opacity-70";
                                    $imgClass = "grayscale opacity-40";
                                    $textClass = "text-gray-400";
                                }
                            @endphp

                            <div class="w-full flex flex-col space-y-3 {{ $cardClass }} rounded-lg p-4 transition-all duration-300 hover:scale-105">
                                {{-- ICON --}}
                                <div class="w-full flex justify-center items-center h-14">
                                    <img src="{{ asset('assets/page-icons/badge-' . $badge->id . '.svg') }}"
                                         alt="{{ $badge->badge_name }}"
                                         class="h-12 w-12 drop-shadow-sm {{ $imgClass }}"
                                         onerror="this.src='{{ asset('assets/page-icons/badge-1.svg') }}'"
                                    />
                                </div>
                                {{-- TEXT --}}
                                <div class="text-center">
                                    <h1 class="font-bold pt-1 text-sm {{ $textClass }} leading-tight truncate">{{ $badge->badge_name }}</h1>
                                    <p class="text-[10px] {{ $textClass }} mt-1 leading-tight">
                                        @if($isLocked)
                                            <i class="fas fa-lock text-[8px]"></i> {{ $badge->min_point }} XP
                                        @elseif($isActive)
                                            <span class="font-bold uppercase text-{{$colorName}}-600">Current Rank</span>
                                        @else
                                            <i class="fas fa-check-circle text-green-600"></i> Done
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        {{-- ========== KONDISI 2: PENDING (FIXED CANCEL BUTTON) ========== --}}
        @elseif ($state == 'pending')
            <div class="min-h-[80vh] flex flex-col items-center justify-center p-6">
                <div class="w-full max-w-lg bg-white rounded-[2.5rem] shadow-2xl shadow-yellow-100 border border-yellow-50 p-10 text-center relative overflow-hidden animate-scale">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-yellow-300 to-orange-400"></div>
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-yellow-50 rounded-full blur-2xl"></div>

                    <div class="relative z-10">
                        <div class="h-28 w-28 bg-yellow-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 border-4 border-white shadow-sm">
                            <i class="fas fa-hourglass-half text-5xl text-yellow-400 animate-pulse"></i>
                        </div>

                        <h2 class="text-3xl font-black text-gray-900 mb-3 tracking-tight">Menunggu Persetujuan</h2>
                        <p class="text-gray-500 mb-8 leading-relaxed font-medium">
                            Permintaanmu untuk bergabung ke kelas <br>
                            <span class="inline-block mt-2 font-bold text-gray-900 bg-gray-100 px-3 py-1 rounded-lg border border-gray-200">{{ $orgAdmin->name ?? 'Organisasi' }}</span> <br>
                            sedang ditinjau oleh pengajar.
                        </p>

                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <a href="{{ route('dashboard.user') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 text-gray-500 hover:text-blue-600 font-bold text-sm transition-colors py-3 px-6 rounded-xl hover:bg-gray-50 border border-transparent hover:border-gray-100">
                                <i class="fas fa-sync-alt {{ request()->has('refresh') ? 'animate-spin' : '' }}"></i> Cek Status
                            </a>

                            {{-- Tombol Batal (Fixed: menggunakan onsubmit pada form) --}}
                            <form id="form-cancel-join" action="{{ route('student.cancel_join') }}" method="POST" class="w-full sm:w-auto" onsubmit="return confirmCancel(event)">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 text-red-500 hover:text-white hover:bg-red-500 font-bold text-sm transition-all py-3 px-6 rounded-xl border border-red-100 hover:border-red-500 hover:shadow-lg hover:shadow-red-200">
                                    <i class="fas fa-times"></i> Batal Bergabung
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        {{-- ========== KONDISI 3: SEARCH ========== --}}
        @elseif ($state == 'search')
            <div class="w-full space-y-4 p-4">
                <header class="w-full max-w-screen-lg mx-auto bg-blue-light-primary rounded-xl p-5 md:p-12 relative overflow-hidden shadow-lg shadow-blue-200/50">
                    <div class="relative z-10">
                        <h1 class="md:text-2xl text-white font-semibold pt-2">Halo, {{ Auth::user()->name }}!</h1>
                        <div class="text-white pt-5">
                            <h1 class="font-semibold pt-2 text-lg">Kamu belum bergabung ke kelas manapun</h1>
                            <p class="text-sm pt-1 text-blue-100">Masukkan ID Organisasi / Kode Kelas dari pengajar Anda.</p>
                        </div>
                        <form action="{{ route('dashboard.user') }}" method="GET" class="w-full flex flex-col md:flex-row items-center gap-3 md:w-3/4 lg:w-1/2 pt-6">
                            <div class="w-full relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" name="organization_query" value="{{ $searchQuery ?? '' }}" placeholder="Masukkan ID / Kode Organisasi" class="w-full border-0 focus:ring-2 focus:ring-yellow-400 rounded-xl shadow-lg py-4 pl-10 px-4 text-gray-800 font-bold placeholder-gray-400" required />
                            </div>
                            <button type="submit" class="w-full md:w-auto bg-yellow-400 hover:bg-yellow-500 text-yellow-900 font-bold py-4 px-8 rounded-xl transition duration-300 shadow-lg transform hover:-translate-y-0.5">
                                Cari
                            </button>
                        </form>
                    </div>
                    <div class="absolute bottom-0 right-0 -mb-10 -mr-10 h-48 w-48 rounded-full bg-white opacity-10 blur-2xl"></div>
                </header>

                <div class="px-0 md:px-4 pb-20">
                    @if (request()->has('organization_query'))
                        @if ($foundOrg)
                            <div class="w-full max-w-screen-md mx-auto mt-8">
                                <div class="bg-white rounded-[24px] shadow-xl border border-blue-100 overflow-hidden relative">
                                    <div class="absolute top-0 left-0 w-full h-1 bg-green-500"></div>
                                    <div class="p-8 text-center">
                                        <p class="text-xs font-bold text-green-500 uppercase tracking-widest mb-4 flex items-center justify-center gap-1">
                                            <i class="fas fa-check-circle"></i> Kelas Ditemukan
                                        </p>
                                        <div class="h-20 w-20 bg-blue-50 rounded-2xl mx-auto flex items-center justify-center text-blue-600 text-3xl font-bold mb-4 shadow-inner">
                                            {{ substr($foundOrg->name, 0, 1) }}
                                        </div>
                                        <h3 class="text-2xl font-black text-gray-900">{{ $foundOrg->name }}</h3>
                                        <p class="text-sm text-gray-400 mb-8">{{ $foundOrg->email }}</p>
                                        <form action="{{ route('student.join') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="admin_id" value="{{ $foundOrg->id }}">
                                            <button type="submit" class="w-full md:w-2/3 mx-auto py-4 bg-gray-900 hover:bg-black text-white rounded-xl font-bold transition shadow-lg flex items-center justify-center gap-2 group transform hover:scale-[1.02]">
                                                <span>Gabung Kelas Ini</span>
                                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="w-full max-w-screen-lg mx-auto bg-white rounded-xl p-8 md:p-12 mt-6 text-center shadow-sm border border-red-50">
                                <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-times text-3xl text-red-400"></i>
                                </div>
                                <h1 class="text-xl font-bold text-gray-900">Tidak ada pencarian yang sesuai</h1>
                                <p class="text-sm text-gray-500 mt-2">ID "<strong>{{ $searchQuery }}</strong>" tidak ditemukan.</p>
                            </div>
                        @endif
                    @else
                        <div class="w-full max-w-screen-lg mx-auto bg-white rounded-xl px-4 py-16 md:py-20 mt-6 text-center border border-gray-100 shadow-sm">
                            <div class="w-full flex justify-center mb-6">
                                <img src="{{ asset('assets/images/empty-sheet.png') }}" alt="Empty" class="h-32 opacity-80" />
                            </div>
                            <h1 class="font-bold text-gray-800 text-lg">Belum masuk kelas</h1>
                            <p class="text-sm text-gray-400 mt-1">Cari ID Organisasi di atas untuk mulai bergabung.</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- COPYRIGHT --}}
        <div class="w-full bg-white text-xs text-center py-4 border-t border-gray-100 text-gray-400 mt-auto">
            <span>Copyright &copy;2026 EduQuiz Dev Team</span>
        </div>
    </div>
@endsection

@push('scripts')

<script>
    // 1. Konfirmasi Pembatalan (Menggunakan Event)
    function confirmCancel(e) {
        e.preventDefault(); // Mencegah submit form otomatis

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Permintaan bergabung akan dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Batalkan!',
            cancelButtonText: 'Kembali',
            showClass: { popup: 'animate__animated animate__fadeInDown' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit form secara manual jika dikonfirmasi
                document.getElementById('form-cancel-join').submit();
            }
        });

        return false;
    }

    // 2. Alert Sukses/Gagal dari Session Laravel
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ session('error') }}",
        });
    @endif
</script>
@endpush
