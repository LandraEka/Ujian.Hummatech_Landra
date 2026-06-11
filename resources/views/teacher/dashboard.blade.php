@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<!-- Hero Welcome -->
<div class="hero-card">
    <h1>Halo, {{ auth()->user()->name }}!</h1>
    <p><i class="fa-solid fa-chalkboard-user"></i> Portal Guru &amp; Administrator Absensi &nbsp;|&nbsp; <i class="fa-solid fa-id-card"></i> NIP: {{ auth()->user()->identifier_number }}</p>
</div>

<!-- Stats Row 1: Global Summary -->
<div class="grid-3" style="margin-bottom: 2rem;">
    <div class="stat-card">
        <div class="stat-icon pink">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div class="stat-value">{{ $totalStudents }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-school"></i>
        </div>
        <div>
            <div class="stat-value">{{ $totalClasses }}</div>
            <div class="stat-label">Total Kelas</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon yellow">
            <i class="fa-solid fa-book"></i>
        </div>
        <div>
            <div class="stat-value">{{ $totalTeachers }}</div>
            <div class="stat-label">Total Guru Pengajar</div>
        </div>
    </div>
</div>

<!-- Stats Row 2: Today's Presence Summary -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa-solid fa-chart-simple"></i> Status Kehadiran Siswa Hari Ini
        </h3>
        <span class="badge badge-pending">{{ date('d M Y') }}</span>
    </div>
    
    <div class="grid-5">
        <div class="stat-card" style="border-left: 4px solid var(--success); padding: 1rem;">
            <div class="stat-icon green" style="width: 35px; height: 35px; font-size: 1rem;">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.35rem;">{{ $presentToday }}</div>
                <div class="stat-label" style="font-size: 0.8rem;">Hadir (Tepat)</div>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid var(--warning); padding: 1rem;">
            <div class="stat-icon yellow" style="width: 35px; height: 35px; font-size: 1rem;">
                <i class="fa-solid fa-user-clock"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.35rem;">{{ $lateToday }}</div>
                <div class="stat-label" style="font-size: 0.8rem;">Terlambat</div>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid var(--info); padding: 1rem;">
            <div class="stat-icon blue" style="width: 35px; height: 35px; font-size: 1rem;">
                <i class="fa-solid fa-hand-holding-medical"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.35rem;">{{ $sickToday }}</div>
                <div class="stat-label" style="font-size: 0.8rem;">Sakit</div>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid #7c3aed; padding: 1rem;">
            <div class="stat-icon" style="width: 35px; height: 35px; font-size: 1rem; background: #f3e8ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.35rem;">{{ $leaveToday }}</div>
                <div class="stat-label" style="font-size: 0.8rem;">Izin</div>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid var(--danger); padding: 1rem;">
            <div class="stat-icon red" style="width: 35px; height: 35px; font-size: 1rem;">
                <i class="fa-solid fa-user-xmark"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size: 1.35rem;">{{ $absentToday }}</div>
                <div class="stat-label" style="font-size: 0.8rem;">Belum Absen/Alpa</div>
            </div>
        </div>
    </div>
</div>

<div class="grid-2">
    <!-- Left Column: Pending Approvals -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fa-solid fa-envelope-open-text"></i> Persetujuan Izin Menunggu
            </h3>
            <span class="badge badge-pending">{{ $pendingPermissions->count() }} Pengajuan</span>
        </div>

        <div class="table-container" style="border: none; margin-top: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Siswa / Kelas</th>
                        <th>Tipe</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPermissions as $perm)
                        <tr>
                            <td>
                                <strong>{{ $perm->student->name }}</strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $perm->student->schoolClass->name ?? '-' }}</div>
                            </td>
                            <td>
                                @if($perm->type == 'sick')
                                    <span class="badge badge-sick">Sakit</span>
                                @else
                                    <span class="badge badge-leave">Izin</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 0.85rem; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $perm->description }}">
                                    {{ $perm->description }}
                                </div>
                                @if($perm->attachment)
                                    <a href="{{ asset('uploads/permissions/' . $perm->attachment) }}" target="_blank" style="font-size: 0.75rem; color: var(--primary-color); display: inline-flex; align-items: center; gap: 0.25rem; margin-top: 0.25rem;">
                                        <i class="fa-solid fa-paperclip"></i> Lihat Dokumen
                                    </a>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.25rem;">
                                    <form action="{{ route('teacher.permissions.approve', $perm->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" title="Setujui">
                                            <i class="fa-solid fa-check"></i> Setuju
                                        </button>
                                    </form>
                                    <form action="{{ route('teacher.permissions.reject', $perm->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" title="Tolak">
                                            <i class="fa-solid fa-xmark"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem;">Tidak ada pengajuan izin yang menunggu persetujuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: Recent Checkins -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fa-solid fa-fingerprint"></i> Absen Masuk Hari Ini
            </h3>
        </div>

        <div class="table-container" style="border: none; margin-top: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Siswa / Kelas</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentCheckins as $check)
                        <tr>
                            <td>
                                <strong>{{ $check->student->name }}</strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $check->student->schoolClass->name ?? '-' }}</div>
                            </td>
                            <td style="font-family: monospace;">{{ $check->time_in }}</td>
                            <td>
                                @if($check->status == 'present')
                                    <span class="badge badge-present">Hadir</span>
                                @else
                                    <span class="badge badge-late">Terlambat</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 2rem;">Belum ada siswa yang melakukan absen masuk hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
