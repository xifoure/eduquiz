@extends('layouts.student')

@section('content')
    <div class="grid-2">
        <div class="card">
            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
                <div style="width: 60px; height: 60px; background: #e0e7ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 24px; font-weight: bold;">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <h2 style="margin: 0;">{{ $user->name }}</h2>
                    <p style="margin: 0;">{{ $user->email }}</p>
                </div>
            </div>
            <hr style="border: 0; border-top: 1px solid var(--border); margin: 20px 0;">
            <p><strong>Bergabung:</strong> {{ $user->created_at->format('d M Y') }}</p>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
            <h3 style="margin-top: 0;">✨ Ringkasan Nilai</h3> <p style="color: #c7d2fe;">Pantau terus perkembangan nilai kuis kamu di sini.</p>
            <h1 style="font-size: 40px; margin: 20px 0;">0 <span style="font-size: 16px;">Total XP</span></h1>
        </div>
    </div>

    <div class="card">
        <h3>📜 Daftar Riwayat Kuis</h3> <table>
            <thead>
                <tr>
                    <th>Nama Kuis</th>
                    <th>Tanggal</th>
                    <th>Nilai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Belum ada riwayat kuis yang dikerjakan.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
