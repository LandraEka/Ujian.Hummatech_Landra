@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
<!-- Header -->
<div class="card-header" style="margin-bottom: 2rem; border-bottom: 2px solid var(--primary-light); padding-bottom: 1rem;">
    <h2 style="color: var(--primary-color); display: flex; align-items: center; gap: 0.5rem; margin: 0;">
        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat &amp; Rekap Absensi Siswa
    </h2>
    <span style="font-weight: 500; color: var(--text-muted);">Akumulasi seluruh catatan kehadiran Anda</span>
</div>

<!-- Recap Cards (5 Items) -->
<div class="grid-5" style="margin-bottom: 2rem;">
    <div class="stat-card" style="border-top: 4px solid var(--success);">
        <div class="stat-icon green" style="width: 40px; height: 40px; font-size: 1.2rem;">
            <i class="fa-solid fa-user-check"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ $recap['present'] }}</div>
            <div class="stat-label">Hadir</div>
        </div>
    </div>

    <div class="stat-card" style="border-top: 4px solid var(--warning);">
        <div class="stat-icon yellow" style="width: 40px; height: 40px; font-size: 1.2rem;">
            <i class="fa-solid fa-user-clock"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ $recap['late'] }}</div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>

    <div class="stat-card" style="border-top: 4px solid var(--info);">
        <div class="stat-icon blue" style="width: 40px; height: 40px; font-size: 1.2rem;">
            <i class="fa-solid fa-hand-holding-medical"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ $recap['sick'] }}</div>
            <div class="stat-label">Sakit</div>
        </div>
    </div>

    <div class="stat-card" style="border-top: 4px solid #7c3aed;">
        <div class="stat-icon" style="width: 40px; height: 40px; font-size: 1.2rem; background-color: #f3e8ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
            <i class="fa-solid fa-envelope"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ $recap['leave'] }}</div>
            <div class="stat-label">Izin</div>
        </div>
    </div>

    <div class="stat-card" style="border-top: 4px solid var(--danger);">
        <div class="stat-icon red" style="width: 40px; height: 40px; font-size: 1.2rem;">
            <i class="fa-solid fa-user-xmark"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ $recap['absent'] }}</div>
            <div class="stat-label">Alpa</div>
        </div>
    </div>
</div>

<!-- History Logs Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa-solid fa-table-list"></i> Jurnal Jurnal Kehadiran Lengkap
        </h3>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam Check-in</th>
                    <th>Kategori Log</th>
                    <th>Status</th>
                    <th>Lampiran Izin</th>
                    <th>Catatan / Keterangan Alasan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td><strong>{{ \Carbon\Carbon::parse($log['date'])->translatedFormat('l, d F Y') }}</strong></td>
                        <td style="font-family: monospace; font-size: 0.95rem;">{{ $log['time'] }}</td>
                        <td>{{ $log['category'] }}</td>
                        <td>
                            @if($log['status'] == 'present')
                                <span class="badge badge-present">Hadir</span>
                            @elseif($log['status'] == 'late')
                                <span class="badge badge-late">Terlambat</span>
                            @elseif($log['status'] == 'sick')
                                <span class="badge badge-sick">Sakit</span>
                            @elseif($log['status'] == 'leave')
                                <span class="badge badge-leave">Izin</span>
                            @elseif($log['status'] == 'absent')
                                <span class="badge badge-absent">Alpa</span>
                            @elseif($log['status'] == 'approved')
                                <span class="badge badge-approved">Disetujui</span>
                            @elseif($log['status'] == 'pending')
                                <span class="badge badge-pending">Terkirim</span>
                            @elseif($log['status'] == 'rejected')
                                <span class="badge badge-rejected">Ditolak</span>
                            @else
                                <span class="badge badge-pending">{{ $log['status'] }}</span>
                            @endif
                        </td>
                        <td>
                            @if($log['attachment'])
                                <a href="{{ asset('uploads/permissions/' . $log['attachment']) }}" target="_blank" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                    <i class="fa-solid fa-paperclip"></i> Lihat File
                                </a>
                            @else
                                <span style="color: var(--text-muted); font-size: 0.85rem;">-</span>
                            @endif
                        </td>
                        <td style="max-width: 300px; white-space: normal; word-wrap: break-word;">
                            {{ $log['description'] }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">Belum ada riwayat pencatatan absen maupun pengajuan izin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
