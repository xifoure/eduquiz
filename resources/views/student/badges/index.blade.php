@extends('layouts.student')

@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --cursor-x: 0px;
            --cursor-y: 0px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
            overflow-x: hidden;
            color: #1e293b;
        }

        /* --- BACKGROUND DYNAMIC --- */
        .bg-grid {
            position: fixed; inset: 0; z-index: -1;
            background-image:
                linear-gradient(rgba(98, 101, 240, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: radial-gradient(circle at center, black 40%, transparent 100%);
        }

        /* Floating Orbs */
        .orb { position: fixed; border-radius: 50%; filter: blur(60px); opacity: 0.4; z-index: -1; animation: floatOrb 10s ease-in-out infinite; }
        .orb-1 { width: 300px; height: 300px; background: #818cf8; top: -10%; left: -10%; }
        .orb-2 { width: 400px; height: 400px; background: #f472b6; bottom: -10%; right: -10%; animation-delay: -5s; }

        @keyframes floatOrb { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(30px, -30px); } }

        /* --- SPOTLIGHT CARD EFFECT --- */
        .spotlight-card {
            position: relative;
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid rgba(0,0,0,0.05);
        }

        /* The Glow Layer */
        .spotlight-card::before {
            content: "";
            position: absolute;
            height: 100%; width: 100%; top: 0; left: 0;
            background: radial-gradient(
                600px circle at var(--mouse-x) var(--mouse-y),
                rgba(255, 255, 255, 0.4),
                transparent 40%
            );
            z-index: 3;
            opacity: 0;
            transition: opacity 0.5s;
            pointer-events: none;
        }

        /* Border Glow */
        .spotlight-card::after {
            content: "";
            position: absolute;
            height: 100%; width: 100%; top: 0; left: 0;
            background: radial-gradient(
                400px circle at var(--mouse-x) var(--mouse-y),
                rgba(99, 102, 241, 0.3),
                transparent 40%
            );
            z-index: 1;
            opacity: 0;
            transition: opacity 0.5s;
        }

        .spotlight-card:hover::before,
        .spotlight-card:hover::after {
            opacity: 1;
        }

        .card-content {
            position: relative;
            z-index: 2;
            height: 100%;
            background: rgba(255,255,255,0.6); /* Slightly transparent inner */
            backdrop-filter: blur(10px);
            border-radius: 1.4rem;
            margin: 1px; /* To show border glow */
        }

        /* Hover Lift */
        .spotlight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -5px rgba(0,0,0,0.1);
        }

        /* --- STATES --- */
        .is-locked .card-content {
            background: #f1f5f9;
            opacity: 0.8;
        }
        .is-locked:hover { transform: none; box-shadow: none; cursor: not-allowed; }

        .is-active {
            box-shadow: 0 0 0 2px #6366f1, 0 20px 25px -5px rgba(99, 102, 241, 0.2);
        }

        /* Floating Icon Animation */
        @keyframes floatIcon { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        .floating-icon { animation: floatIcon 4s ease-in-out infinite; }

        /* --- COLORS --- */
        .theme-yellow { --main-color: #f59e0b; --bg-soft: #fffbeb; }
        .theme-blue   { --main-color: #3b82f6; --bg-soft: #eff6ff; }
        .theme-green  { --main-color: #10b981; --bg-soft: #ecfdf5; }
        .theme-teal   { --main-color: #14b8a6; --bg-soft: #f0fdfa; }
        .theme-red    { --main-color: #ef4444; --bg-soft: #fef2f2; }
        .theme-purple { --main-color: #8b5cf6; --bg-soft: #f5f3ff; }

        .badge-icon-box {
            background: var(--bg-soft);
            color: var(--main-color);
            box-shadow: 0 8px 16px -4px rgba(0,0,0,0.05);
        }
        .spotlight-card:hover .badge-icon-box {
            background: var(--main-color);
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        /* --- HERO CARD --- */
        .hero-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.6);
            box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.15);
        }

        /* Button Magnetic Effect */
        .btn-magnetic { transition: transform 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
    </style>
@endpush

@section('content')
    <div class="bg-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 py-10 mb-20">

        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-indigo-100 shadow-sm mb-4 animate-bounce" style="animation-duration: 3s">
                <i class="fas fa-trophy text-yellow-500"></i>
                <span class="text-xs font-bold text-indigo-900 tracking-wide uppercase">Gamification Zone</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold text-slate-800 tracking-tight mb-2">
                Hall of <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-pink-500">Badges</span>
            </h1>
            <p class="text-slate-500 font-medium text-lg max-w-2xl mx-auto">
                Setiap kuis adalah langkah baru. Kumpulkan XP dan raih gelar tertinggi!
            </p>
        </div>

        <div class="hero-glass rounded-[2rem] p-2 mb-14 transform hover:scale-[1.01] transition-all duration-500">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-[1.8rem] p-8 md:p-12 text-white relative overflow-hidden group">

                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-1000"></div>

                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="flex items-center gap-8 w-full md:w-auto">
                        <div class="w-24 h-24 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center text-5xl shadow-2xl border border-white/20 floating-icon">
                            ⚡
                        </div>
                        <div>
                            <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest mb-1">Total Experience Points</p>
                            <h2 class="text-7xl font-black tracking-tighter drop-shadow-lg">
                                {{ number_format($totalPoints) }}
                            </h2>
                        </div>
                    </div>

                    <div class="w-full md:w-1/2 bg-black/20 backdrop-blur-md rounded-2xl p-6 border border-white/10 shadow-lg">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-bold text-indigo-200 uppercase">Target Berikutnya</span>
                            <span class="bg-white/90 text-indigo-900 text-[10px] font-black px-2 py-1 rounded shadow-sm">
                                {{ $nextBadge ? '+'.$pointsNeeded.' XP' : 'MAX' }}
                            </span>
                        </div>
                        <div class="flex items-end justify-between mb-2">
                            <h3 class="text-2xl font-bold">{{ $nextBadge ? $nextBadge->badge_name : 'Top Rank Reached!' }}</h3>
                            <span class="text-lg font-bold">{{ round($progress) }}%</span>
                        </div>

                        <div class="w-full h-3 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full relative overflow-hidden" style="width: {{ $progress }}%">
                                <div class="absolute inset-0 bg-white/30 w-full h-full animate-[shimmer_2s_infinite]"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="badge-grid">
            @foreach($allBadges as $badge)
                @php
                    $isFinished = $totalPoints > $badge->max_point;
                    $isActive   = $totalPoints >= $badge->min_point && $totalPoints <= $badge->max_point;
                    $isLocked   = $totalPoints < $badge->min_point;

                    // Theme Mapping
                    $map = [
                        'First Step'     => ['theme' => 'theme-yellow', 'icon' => 'fas fa-medal'],
                        'Quick Learner'  => ['theme' => 'theme-blue',   'icon' => 'fas fa-stopwatch'],
                        'Perfect Scorer' => ['theme' => 'theme-green',  'icon' => 'fas fa-bullseye'],
                        'Champion'       => ['theme' => 'theme-teal',   'icon' => 'fas fa-trophy'],
                        'On Fire'        => ['theme' => 'theme-red',    'icon' => 'fas fa-fire'],
                        'Quiz Master'    => ['theme' => 'theme-purple', 'icon' => 'fas fa-crown'],
                    ];

                    $style = $map[$badge->badge_name] ?? ['theme' => 'theme-blue', 'icon' => 'fas fa-star'];
                    $themeClass = $style['theme'];
                    $range = $badge->max_point - $badge->min_point;
                    $currProg = ($isFinished) ? 100 : (($isActive) ? (($totalPoints - $badge->min_point) / ($range ?: 1)) * 100 : 0);
                @endphp

                <div class="spotlight-card group {{ $isActive ? 'is-active' : '' }} {{ $isLocked ? 'is-locked' : $themeClass }}">
                    <div class="card-content p-6 flex flex-col h-full">

                        @if($isLocked)
                            <div class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-100/50 backdrop-blur-[2px]">
                                <i class="fas fa-lock text-3xl text-slate-400 mb-2"></i>
                                <span class="text-[10px] font-extrabold text-slate-500 bg-white px-3 py-1 rounded-full shadow-sm">TERKUNCI</span>
                            </div>
                        @endif

                        <div class="flex items-start justify-between mb-6 relative z-10">
                            <div class="badge-icon-box w-16 h-16 rounded-2xl flex items-center justify-center text-3xl transition-all duration-300">
                                <i class="{{ $style['icon'] }}"></i>
                            </div>

                            @if($isActive)
                                <span class="flex h-3 w-3 relative">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span>
                                </span>
                            @elseif($isFinished)
                                <div class="text-green-500 bg-green-50 rounded-full p-1"><i class="fas fa-check-circle text-xl"></i></div>
                            @endif
                        </div>

                        <div class="mb-4 flex-grow relative z-10">
                            <h3 class="text-xl font-bold text-slate-800 mb-1 group-hover:text-indigo-600 transition-colors">
                                {{ $badge->badge_name }}
                            </h3>
                            <span class="inline-block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3">
                                Min: {{ number_format($badge->min_point) }} XP
                            </span>
                            <p class="text-xs font-medium text-slate-500 leading-relaxed {{ $isLocked ? 'blur-sm' : '' }}">
                                {{ $badge->description }}
                            </p>
                        </div>

                        <div class="mt-auto relative z-10">
                            @if(!$isLocked)
                                <div class="flex justify-between text-[10px] font-bold mb-1.5 text-slate-400">
                                    <span>Progress</span>
                                    <span>{{ round($currProg) }}%</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-1000"
                                         style="width: {{ $currProg }}%; background-color: var(--main-color);"></div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-16 text-center">
            <a href="{{ route('student.myquiz') }}" id="btn-back" class="btn-magnetic inline-flex items-center justify-center px-10 py-4 font-bold text-white bg-slate-900 rounded-full hover:bg-indigo-600 hover:shadow-2xl transition-all duration-300 group">
                <i class="fas fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Kuis
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. CONFETTI (Efek Seru)
            confetti({ particleCount: 100, spread: 70, origin: { y: 0.6 }, colors: ['#6366f1', '#a855f7', '#fbbf24'] });

            // 2. SPOTLIGHT EFFECT LOGIC
            const cards = document.querySelectorAll(".spotlight-card");

            document.getElementById("badge-grid").onmousemove = e => {
                for(const card of cards) {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    card.style.setProperty("--mouse-x", `${x}px`);
                    card.style.setProperty("--mouse-y", `${y}px`);
                }
            }

            // 3. MAGNETIC BUTTON
            const btn = document.getElementById('btn-back');
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;
                btn.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'translate(0px, 0px)';
            });
        });
    </script>
@endsection
