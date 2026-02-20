@extends('layouts.student')

@section('content')
   <section class="max-w-6xl mx-auto px-4 py-20 bg-cream">

    <!-- judul header -->
    <div class="text-center mb-14">
        <h2 class="text-4xl md:text-5xl font-extrabold text-black">
            <img src="{{ asset('images/throphy.png') }}" alt="throphy">
            Leaderboard <span class="bg-yellow-400 px-3 py-1 rounded-xl">Quisin</span>
        </h2>
        <p class="mt-4 text-slate-600 max-w-xl mx-auto">
            Ranking of The Best Quisin Students
        </p>

        <!-- tombol waktu -->
        <div class="mt-8 inline-flex gap-2 bg-white p-2 rounded-full border-2 border-black">
            <a href="?type=daily"
               class="px-6 py-2 rounded-full font-semibold transition"
               >
               {{-- {{ $type == 'daily' ? 'bg-yellow-400 text-black' : 'text-black hover:bg-yellow-100' }}" --}}
                Daily
            </a>
            <a href="?type=weekly"
               class="px-6 py-2 rounded-full font-semibold transition"
               >
               {{-- {{ $type == 'weekly' ? 'bg-yellow-400 text-black' : 'text-black hover:bg-yellow-100' }}" --}}
                Weekly
            </a>
        </div>
    </div>

    <!-- sang para juara -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">

        <!-- silver ranked -->
        @if(isset($leaderboard[1]))
        <div class="bg-white border-2 border-black rounded-3xl p-6 text-center md:mt-10">
            <div class="text-2xl mb-2"><img src="{{ asset('images/silver-medal.png') }}" alt="Silver Medal"></div>
            <h3 class="text-xl font-bold">{{ $leaderboard[1]->name }}</h3>
            <p class="mt-2 font-semibold">{{ $leaderboard[1]->total_point }} Point</p>
        </div>
        @endif

        <!-- juara bertahan -->
        @if(isset($leaderboard[0]))
        <div class="bg-yellow-400 border-2 border-black rounded-3xl p-8 text-center shadow-lg scale-105">
            <div class="text-3xl mb-2"img src="{{ asset('images/gold-medal.png') }}" alt="Gold Medal"></div>
            <h3 class="text-2xl font-extrabold">{{ $leaderboard[0]->name }}</h3>
            <p class="mt-2 text-lg font-bold">
                {{ $leaderboard[0]->total_point }} Point
            </p>
        </div>
        @endif

        <!-- juara 3 ranked -->
        @if(isset($leaderboard[2]))
        <div class="bg-white border-2 border-black rounded-3xl p-6 text-center md:mt-10">
            <div class="text-2xl mb-2" img src="{{ asset('images/perunggu-medal.png') }}" alt="Bronze Medal"></div>
            <h3 class="text-xl font-bold">{{ $leaderboard[2]->name }}</h3>
            <p class="mt-2 font-semibold">{{ $leaderboard[2]->total_point }} Point</p>
        </div>
        @endif

    </div>

    <!-- ranked quisin -->
    <div class="bg-white border-2 border-black rounded-3xl overflow-hidden">
        <table class="w-full text-sm md:text-base">
            <thead class="bg-black text-white">
                <tr>
                    <th class="py-4 px-4">Rank</th>
                    <th class="py-4 px-4 text-left">Nama</th>
                    <th class="py-4 px-4">Point</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaderboard as $index => $user)
                <tr class="border-t border-black
                    {{ auth()->check() && auth()->id() == $user->id ? 'bg-yellow-100 font-bold' : '' }}">
                    <td class="py-4 px-4 text-center">{{ $index + 1 }}</td>
                    <td class="py-4 px-4">{{ $user->name }}</td>
                    <td class="py-4 px-4 text-center">{{ $user->total_point }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</section>
@endsection
