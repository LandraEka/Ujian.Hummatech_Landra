@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<!-- Hero Welcome -->
<div class="hero-card">
    <h1>Halo, {{ auth()->user()->name }}!</h1>
    <p><i class="fa-solid fa-school"></i> {{ auth()->user()->schoolClass->name ?? 'Tidak Terdaftar di Kelas' }} &nbsp;|&nbsp; <i class="fa-solid fa-id-card"></i> NISN: {{ auth()->user()->identifier_number }}</p>
</div>

<div class="grid-2">
    <!-- Left Column: Clock & Attendance Action -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fa-regular fa-clock"></i> Absensi Hari Ini
            </h3>
            <span class="badge badge-pending">{{ date('d M Y') }}</span>
        </div>

        <div class="clock-widget">
            <div id="live-clock" class="clock-time">00:00:00</div>
            <div class="clock-date" id="live-date">Memuat waktu...</div>
        </div>

        @if($todayAttendance)
            <div class="alert alert-success" style="margin-top: 1rem;">
                <i class="fa-solid fa-circle-check" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Anda Sudah Absen Masuk!</strong>
                    <div style="font-size: 0.9rem; margin-top: 0.25rem;">
                        Jam Masuk: <strong>{{ $todayAttendance->time_in }}</strong> | 
                        Status: <strong style="text-transform: uppercase;">{{ $todayAttendance->status == 'present' ? 'Hadir (Tepat Waktu)' : 'Terlambat' }}</strong>
                        @if($todayAttendance->notes)
                            <br>Catatan: <em>"{{ $todayAttendance->notes }}"</em>
                        @endif
                    </div>
                </div>
            </div>
        @elseif($todayPermission)
            <div class="alert alert-info" style="margin-top: 1rem;">
                <i class="fa-solid fa-file-circle-check" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Status Hari Ini: Pengajuan Izin</strong>
                    <div style="font-size: 0.9rem; margin-top: 0.25rem;">
                        Tipe: <strong>{{ $todayPermission->type == 'sick' ? 'Sakit' : 'Izin' }}</strong> |
                        Status: 
                        @if($todayPermission->status == 'pending')
                            <span class="badge badge-pending">Terkirim</span>
                        @elseif($todayPermission->status == 'approved')
                            <span class="badge badge-approved">Disetujui</span>
                        @else
                            <span class="badge badge-rejected">Ditolak</span>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <!-- Clock-in Form -->
            <form action="{{ route('student.attendance.checkin') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="notes" class="form-label">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" id="notes" class="form-control" placeholder="Contoh: Hadir di kelas pagi / Kendala jalan">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block pulse-btn" style="height: 55px; font-size: 1.1rem; border-radius: var(--border-radius-md);">
                    <i class="fa-solid fa-fingerprint"></i> Kirim Absen Masuk
                </button>
            </form>
        @endif
    </div>

    <!-- Right Column: Quick Recap Stats -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fa-solid fa-chart-pie"></i> Rekap Kehadiran
            </h3>
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 500;">Semua Semester</span>
        </div>

        <div class="grid-2" style="gap: 1rem;">
            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $recap['present'] }}</div>
                    <div class="stat-label">Hadir</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon yellow">
                    <i class="fa-solid fa-user-clock"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $recap['late'] }}</div>
                    <div class="stat-label">Terlambat</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-hand-holding-medical"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $recap['sick'] }}</div>
                    <div class="stat-label">Sakit</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $recap['leave'] }}</div>
                    <div class="stat-label">Izin</div>
                </div>
            </div>
        </div>

        <div class="stat-card" style="margin-top: 1rem; background: var(--primary-ultra-light);">
            <div class="stat-iconred" style="width: 40px; height: 40px; border-radius: 50%; background: #fee2e2; color: var(--danger); display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="fa-solid fa-user-xmark"></i>
            </div>
            <div style="margin-left: 0.5rem;">
                <span class="stat-label">Tanpa Keterangan (Alpa):</span>
                <strong class="stat-value" style="font-size: 1.25rem; margin-left: 0.5rem; color: var(--danger);">{{ $recap['absent'] }}</strong>
            </div>
        </div>
    </div>
</div>

<!-- History Section -->
<div class="card" style="margin-top: 2rem;">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fa-solid fa-clock-rotate-left"></i> Aktivitas Absensi Terbaru
        </h3>
        <a href="{{ route('student.history') }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.85rem;">Lihat Semua</a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Tipe Log</th>
                    <th>Status</th>
                    <th>Keterangan / Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($history as $log)
                    <tr>
                        <td><strong>{{ \Carbon\Carbon::parse($log['date'])->translatedFormat('d F Y') }}</strong></td>
                        <td>{{ $log['time'] }}</td>
                        <td>{{ $log['type'] }}</td>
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
                            @else
                                <span class="badge badge-pending">{{ $log['status'] }}</span>
                            @endif
                        </td>
                        <td>{{ $log['notes'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada riwayat aktivitas absensi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateClock() {
        const now = new Date();
        
        // Time
        let hours = now.getHours().toString().padStart(2, '0');
        let minutes = now.getMinutes().toString().padStart(2, '0');
        let seconds = now.getSeconds().toString().padStart(2, '0');
        document.getElementById('live-clock').textContent = `${hours}:${minutes}:${seconds}`;
        
        // Date
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('live-date').textContent = now.toLocaleDateString('id-ID', options);
    }
    
    // Run clock immediately and start interval
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endsection
