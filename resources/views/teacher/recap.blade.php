@extends('layouts.app')

@section('title', 'Rekap Kehadiran Siswa')

@section('content')
<div class="card-header" style="margin-bottom: 2rem; border-bottom: 2px solid var(--primary-light); padding-bottom: 1rem;">
    <h2 style="color: var(--primary-color); display: flex; align-items: center; gap: 0.5rem; margin: 0;">
        <i class="fa-solid fa-file-invoice"></i> Rekapitulasi Kehadiran Siswa
    </h2>
    <span style="font-weight: 500; color: var(--text-muted);">Pantau dan saring data absensi harian serta akumulasi kehadiran</span>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="border-bottom: 1px solid var(--primary-ultra-light); margin-bottom: 1rem; padding-bottom: 0.5rem;">
        <h3 class="card-title" style="font-size: 1.1rem;">
            <i class="fa-solid fa-filter"></i> Saring Rekap Kehadiran
        </h3>
    </div>
    
    <form action="{{ route('teacher.recap') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-end;">
        <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
            <label for="class_id" class="form-label">Pilih Kelas</label>
            <select name="class_id" id="class_id" class="form-control">
                <option value="">-- Semua Kelas --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
            <label for="date" class="form-label">Pilih Tanggal</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ $date }}" max="{{ date('Y-m-d') }}">
        </div>

        <button type="submit" class="btn btn-primary" style="height: 48px;">
            <i class="fa-solid fa-magnifying-glass"></i> Tampilkan Rekap
        </button>
    </form>
</div>

<div class="card">
    <div class="card-header" style="justify-content: space-between;">
        <h3 class="card-title">
            <i class="fa-solid fa-table"></i> Jurnal Kehadiran: {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
        </h3>
        
        <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 500;">
            Keterangan Singkatan: <strong>H</strong> (Hadir) | <strong>T</strong> (Terlambat) | <strong>S</strong> (Sakit) | <strong>I</strong> (Izin) | <strong>A</strong> (Alpa)
        </span>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th rowspan="2" style="vertical-align: middle;">Siswa</th>
                    <th rowspan="2" style="vertical-align: middle;">Kelas</th>
                    <th colspan="3" style="text-align: center; border-bottom: 1px solid var(--primary-light);">Hari Terpilih ({{ \Carbon\Carbon::parse($date)->translatedFormat('d M') }})</th>
                    <th colspan="5" style="text-align: center; border-bottom: 1px solid var(--primary-light);">Akumulasi Rekap (Semua Hari)</th>
                </tr>
                <tr style="font-size: 0.8rem; background: var(--primary-ultra-light);">
                    <th style="text-align: center; width: 130px;">Status</th>
                    <th style="text-align: center; width: 100px;">Jam</th>
                    <th>Catatan Harian</th>
                    <th style="text-align: center; width: 50px; color: var(--success);">H</th>
                    <th style="text-align: center; width: 50px; color: var(--warning);">T</th>
                    <th style="text-align: center; width: 50px; color: var(--info);">S</th>
                    <th style="text-align: center; width: 50px; color: #7c3aed;">I</th>
                    <th style="text-align: center; width: 50px; color: var(--danger);">A</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recapData as $data)
                    <tr>
                        <td>
                            <strong>{{ $data['student']->name }}</strong>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">NISN: {{ $data['student']->identifier_number }}</div>
                        </td>
                        <td>{{ $data['student']->schoolClass->name ?? '-' }}</td>
                        <td style="text-align: center;">
                            @if($data['today_status'] == 'present')
                                <span class="badge badge-present">Hadir</span>
                            @elseif($data['today_status'] == 'late')
                                <span class="badge badge-late">Terlambat</span>
                            @elseif($data['today_status'] == 'sick')
                                <span class="badge badge-sick">Sakit</span>
                            @elseif($data['today_status'] == 'leave')
                                <span class="badge badge-leave">Izin</span>
                            @elseif($data['today_status'] == 'pending_sick')
                                <span class="badge badge-pending">Sakit (Tunda)</span>
                            @elseif($data['today_status'] == 'pending_leave')
                                <span class="badge badge-pending">Izin (Tunda)</span>
                            @elseif($data['today_status'] == 'absent')
                                <span class="badge badge-absent">Alpa</span>
                            @else
                                <span class="badge badge-pending" style="background-color: #fee2e2; color: var(--danger);">Belum Absen</span>
                            @endif
                        </td>
                        <td style="text-align: center; font-family: monospace; font-size: 0.9rem;">
                            {{ $data['today_time'] }}
                        </td>
                        <td style="font-size: 0.85rem; max-width: 200px; white-space: normal; word-wrap: break-word;">
                            {{ $data['today_notes'] }}
                        </td>
                        <!-- Recap counts -->
                        <td style="text-align: center; font-weight: 600; color: var(--success);">{{ $data['stats']['present'] }}</td>
                        <td style="text-align: center; font-weight: 600; color: var(--warning);">{{ $data['stats']['late'] }}</td>
                        <td style="text-align: center; font-weight: 600; color: var(--info);">{{ $data['stats']['sick'] }}</td>
                        <td style="text-align: center; font-weight: 600; color: #7c3aed;">{{ $data['stats']['leave'] }}</td>
                        <td style="text-align: center; font-weight: 600; color: var(--danger);">{{ $data['stats']['absent'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center; color: var(--text-muted); padding: 2rem;">Tidak ada data siswa untuk ditampilkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
