@extends('layouts.organization')

@section('content')
    <div class="flex-1 flex flex-col h-screen overflow-y-auto custom-scrollbar relative">
        <header class="md:hidden bg-white border-b border-gray-100 p-4 flex items-center justify-between sticky top-0 z-30">
            <a href="{{ route('organization.peserta.index') }}" class="text-gray-500"><i class="fas fa-arrow-left text-xl"></i></a>
            <span class="font-bold text-gray-900">Detail Profil Peserta</span>
        </header>

        <main class="p-6 md:p-10 max-w-7xl mx-auto w-full">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <a href="{{ route('organization.peserta.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#5454FF] transition mb-1 group">
                        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar
                    </a>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Detail Informasi Peserta</h1>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('organization.peserta.edit', $user->id) }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-700 font-bold rounded-2xl hover:bg-gray-50 transition shadow-sm flex items-center gap-2">
                        <i class="fas fa-user-edit text-xs"></i> Edit Profil
                    </a>
                    <button onclick="confirmKick()" class="px-6 py-3 bg-red-50 text-red-600 border border-red-100 font-bold rounded-2xl hover:bg-red-600 hover:text-white transition shadow-sm flex items-center gap-2">
                        <i class="fas fa-user-minus text-xs"></i> Keluarkan
                    </button>
                    <form id="kick-form" action="{{ route('organization.peserta.destroy', $user->id) }}" method="POST" class="hidden">
                        @csrf @method('DELETE')
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- KOLOM KIRI --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-[32px] shadow-sm border border-gray-100 p-8 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-br from-[#5454FF] to-[#818CF8]"></div>

                        <div class="relative z-10">
                            <div class="h-32 w-32 rounded-[2rem] border-4 border-white shadow-xl bg-white mx-auto flex items-center justify-center overflow-hidden mb-6 group">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="h-full w-full bg-indigo-50 flex items-center justify-center">
                                        <span class="text-4xl font-black text-[#5454FF]">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                                    </div>
                                @endif
                            </div>

                            <h2 class="text-2xl font-black text-gray-900 mb-1 leading-tight">{{ $user->name }}</h2>
                            <p class="text-sm font-medium text-gray-400 mb-6 italic">{{ $user->email }}</p>

                            <div class="flex flex-col gap-2">
                                <div class="px-4 py-2 rounded-2xl bg-blue-50 text-blue-700 text-[10px] font-black uppercase tracking-widest border border-blue-100 mx-auto">
                                    <i class="fas fa-check-circle mr-1"></i> Anggota Aktif
                                </div>
                                <div class="text-[10px] font-bold text-gray-300 uppercase tracking-tighter">
                                    ID Peserta: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Kontak --}}
                    <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 p-6">
                        <h3 class="text-gray-900 font-black text-xs uppercase tracking-widest mb-6 flex items-center gap-2">
                            <i class="fas fa-id-badge text-[#5454FF]"></i> Informasi Kontak
                        </h3>
                        <div class="space-y-5">
                            <div class="flex items-center gap-4 group">
                                <div class="h-10 w-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fab fa-whatsapp text-lg"></i></div>
                                <div class="flex-1">
                                    <p class="text-[10px] text-gray-400 font-black uppercase leading-none mb-1">WhatsApp</p>
                                    <p class="text-sm font-bold text-gray-900 leading-none">{{ $user->whatsapp ?? 'Belum terisi' }}</p>
                                </div>
                                @if($user->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $user->whatsapp) }}" target="_blank" class="h-8 w-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-green-500 hover:text-white transition-all">
                                        <i class="fas fa-external-link-alt text-[10px]"></i>
                                    </a>
                                @endif
                            </div>

                            <div class="flex items-center gap-4 group">
                                <div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform"><i class="far fa-envelope text-lg"></i></div>
                                <div class="flex-1">
                                    <p class="text-[10px] text-gray-400 font-black uppercase leading-none mb-1">Email</p>
                                    <p class="text-sm font-bold text-gray-900 leading-none">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-[28px] shadow-sm border border-gray-100 p-8">
                        <h3 class="text-lg font-black text-gray-900 mb-8 flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-blue-50 text-[#5454FF] flex items-center justify-center"><i class="fas fa-database"></i></div>
                            Detail Akun & Log Keanggotaan
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Tanggal Gabung --}}
                            <div class="flex flex-col p-5 bg-[#F8F9FD] rounded-2xl border border-gray-100">
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tanggal Bergabung</span>
                                <span class="text-lg font-black text-gray-900 leading-none">{{ $user->created_at->translatedFormat('d F Y') }}</span>
                                <span class="text-[10px] text-gray-400 font-bold mt-1 italic">{{ $user->created_at->format('H:i') }} WIB</span>
                            </div>

                            {{-- Status Verifikasi WhatsApp --}}
                            <div class="flex flex-col p-5 bg-[#F8F9FD] rounded-2xl border border-gray-100 transition-hover hover:border-green-200">
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Verifikasi WhatsApp</span>
                                <div class="flex items-center gap-2">
                                    @if($user->whatsapp_verified_at)
                                        <div class="h-2.5 w-2.5 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]"></div>
                                        <span class="text-sm font-black text-green-600 uppercase tracking-tight">Nomor Terverifikasi</span>
                                    @else
                                        <div class="h-2.5 w-2.5 rounded-full bg-orange-400 animate-pulse shadow-[0_0_8px_rgba(251,146,60,0.6)]"></div>
                                        <span class="text-sm font-black text-orange-500 uppercase tracking-tight">Belum Verifikasi</span>
                                    @endif
                                </div>
                                <div class="mt-2 flex flex-col">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase italic">{{ $user->whatsapp_verified_at ? 'Valid Sejak:' : 'Status Konten:' }}</span>
                                    <span class="text-[11px] text-gray-600 font-medium">
                                        {{ $user->whatsapp_verified_at ? $user->whatsapp_verified_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Menunggu konfirmasi nomor' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Update Terakhir --}}
                            <div class="flex flex-col p-5 bg-[#F8F9FD] rounded-2xl border border-gray-100">
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Pembaruan Profil</span>
                                <span class="text-lg font-black text-gray-900 leading-none">{{ $user->updated_at->diffForHumans() }}</span>
                                <span class="text-[10px] text-gray-400 font-bold mt-1 uppercase">{{ $user->updated_at->format('d M Y, H:i') }}</span>
                            </div>

                            {{-- Role Internal --}}
                            <div class="flex flex-col p-5 bg-[#F8F9FD] rounded-2xl border border-gray-100">
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tingkat Akses</span>
                                <span class="text-lg font-black text-gray-900 leading-none uppercase">PESERTA AKTIF</span>
                                <span class="text-[10px] text-gray-400 font-bold mt-1">Status: Sinkron dengan Database</span>
                            </div>
                        </div>
                    </div>

                    {{-- Progres Kuis --}}
                    <div class="bg-white rounded-[28px] shadow-sm border border-gray-100 p-8">
                        <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center"><i class="fas fa-chart-line"></i></div>
                            Capaian EduQuiz
                        </h3>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                            <div class="p-4 border border-gray-100 rounded-2xl bg-gray-50/50">
                                <p class="text-2xl font-black text-gray-900">0</p>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Kuis Selesai</p>
                            </div>
                            <div class="p-4 border border-gray-100 rounded-2xl bg-gray-50/50">
                                <p class="text-2xl font-black text-green-600">0%</p>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Rata-rata Skor</p>
                            </div>
                            <div class="p-4 border border-gray-100 rounded-2xl bg-gray-50/50">
                                <p class="text-2xl font-black text-blue-600">0</p>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Badge Koleksi</p>
                            </div>
                            <div class="p-4 border border-gray-100 rounded-2xl bg-gray-50/50">
                                <p class="text-2xl font-black text-indigo-600">0</p>
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Total Poin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function confirmKick() {
            Swal.fire({
                title: 'Konfirmasi Pengeluaran',
                text: "Apakah Anda yakin ingin mengeluarkan {{ $user->name }}? Seluruh riwayat anggota di organisasi ini akan terputus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                confirmButtonText: 'Ya, Keluarkan!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-[30px] border border-gray-100 shadow-2xl',
                    confirmButton: 'rounded-xl font-bold px-6 py-3',
                    cancelButton: 'rounded-xl font-bold px-6 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('kick-form').submit();
                }
            });
        }
    </script>
@endsection
