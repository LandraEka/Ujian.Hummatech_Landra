@extends('layouts.app')

@section('title', 'Persetujuan Izin Siswa')

@section('content')
<div class="card-header" style="margin-bottom: 2rem; border-bottom: 2px solid var(--primary-light); padding-bottom: 1rem;">
    <h2 style="color: var(--primary-color); display: flex; align-items: center; gap: 0.5rem; margin: 0;">
        <i class="fa-solid fa-clipboard-question"></i> Persetujuan Surat Izin &amp; Sakit Siswa
    </h2>
    <span style="font-weight: 500; color: var(--text-muted);">Kelola pengajuan tidak masuk (sakit/izin) dari siswa</span>
</div>

<div class="card">
    <!-- Filter bar -->
    <div class="card-header" style="flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid var(--primary-ultra-light);">
        <h3 class="card-title" style="font-size: 1.1rem;">
            <i class="fa-solid fa-filter"></i> Saring Data
        </h3>
        
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('teacher.permissions', ['status' => 'all']) }}" class="btn {{ $status == 'all' ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                Semua
            </a>
            <a href="{{ route('teacher.permissions', ['status' => 'pending']) }}" class="btn {{ $status == 'pending' ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                Menunggu ({{ \App\Models\Permission::where('status', 'pending')->count() }})
            </a>
            <a href="{{ route('teacher.permissions', ['status' => 'approved']) }}" class="btn {{ $status == 'approved' ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                Disetujui
            </a>
            <a href="{{ route('teacher.permissions', ['status' => 'rejected']) }}" class="btn {{ $status == 'rejected' ? 'btn-primary' : 'btn-secondary' }}" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                Ditolak
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Tanggal Izin</th>
                    <th>Jenis Izin</th>
                    <th>Keterangan Alasan</th>
                    <th>Lampiran Bukti</th>
                    <th>Status</th>
                    <th>Verifikator</th>
                    <th>Aksi Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permissions as $perm)
                    <tr>
                        <td>
                            <strong>{{ $perm->student->name }}</strong>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">NISN: {{ $perm->student->identifier_number }}</div>
                        </td>
                        <td>{{ $perm->student->schoolClass->name ?? '-' }}</td>
                        <td><strong>{{ \Carbon\Carbon::parse($perm->date)->translatedFormat('d F Y') }}</strong></td>
                        <td>
                            @if($perm->type == 'sick')
                                <span class="badge badge-sick">Sakit</span>
                            @else
                                <span class="badge badge-leave">Izin</span>
                            @endif
                        </td>
                        <td style="max-width: 250px; white-space: normal; word-wrap: break-word;">
                            {{ $perm->description }}
                        </td>
                        <td>
                            @if($perm->attachment)
                                <a href="{{ asset('uploads/permissions/' . $perm->attachment) }}" target="_blank" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                    <i class="fa-solid fa-paperclip"></i> Buka File
                                </a>
                            @else
                                <span style="color: var(--text-muted); font-size: 0.85rem;">Tidak Ada</span>
                            @endif
                        </td>
                        <td>
                            @if($perm->status == 'pending')
                                <span class="badge badge-pending">Menunggu</span>
                            @elseif($perm->status == 'approved')
                                <span class="badge badge-approved">Disetujui</span>
                            @else
                                <span class="badge badge-rejected">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            @if($perm->approver)
                                <strong style="color: var(--primary-color);">{{ $perm->approver->name }}</strong>
                            @else
                                <span style="color: var(--text-muted); font-style: italic; font-size: 0.85rem;">Belum diproses</span>
                            @endif
                        </td>
                        <td>
                            @if($perm->status == 'pending')
                                <div style="display: flex; gap: 0.5rem;">
                                    <form action="{{ route('teacher.permissions.approve', $perm->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                            <i class="fa-solid fa-check"></i> Setuju
                                        </button>
                                    </form>
                                    <form action="{{ route('teacher.permissions.reject', $perm->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                            <i class="fa-solid fa-xmark"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div style="display: flex; gap: 0.5rem;">
                                    <!-- Allow changing state if already processed (correction) -->
                                    @if($perm->status == 'approved')
                                        <form action="{{ route('teacher.permissions.reject', $perm->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; border-color: var(--danger); color: var(--danger);">
                                                Batalkan &amp; Tolak
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('teacher.permissions.approve', $perm->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; border-color: var(--success); color: var(--success);">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--text-muted); padding: 2rem;">Tidak ada data pengajuan izin dengan status ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
