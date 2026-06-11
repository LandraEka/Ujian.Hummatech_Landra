@extends('layouts.app')

@section('title', 'Pengajuan Izin & Sakit')

@section('content')
<div class="grid-3" style="grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Left Column: Submission Form -->
    <div class="card" style="height: fit-content;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fa-solid fa-file-signature"></i> Formulir Pengajuan
            </h3>
        </div>

        <form action="{{ route('student.permission.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="date" class="form-label">Tanggal Izin</label>
                <input type="date" name="date" id="date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="type" class="form-label">Jenis Izin</label>
                <select name="type" id="type" class="form-control" required>
                    <option value="sick" {{ old('type') == 'sick' ? 'selected' : '' }}>Sakit (Demam, Flu, Rawat Jalan, dll)</option>
                    <option value="leave" {{ old('type') == 'leave' ? 'selected' : '' }}>Izin (Acara Keluarga, Kepentingan Mendesak)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Keterangan / Alasan</label>
                <textarea name="description" id="description" rows="4" class="form-control" placeholder="Tuliskan keterangan detail alasan ketidakhadiran Anda..." required minlength="10">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="attachment" class="form-label">Lampiran Bukti (Opsional)</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="attachment" id="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <small style="color: var(--text-muted); display: block; margin-top: 0.25rem;">Format: JPG, PNG, PDF (Maks. 2MB). Surat dokter atau surat wali murid.</small>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 1rem;">
                <i class="fa-solid fa-paper-plane"></i> Kirim Pengajuan Izin
            </button>
        </form>
    </div>

    <!-- Right Column: Status & History -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fa-solid fa-list-check"></i> Status Pengajuan Izin Anda
            </h3>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal Izin</th>
                        <th>Tipe</th>
                        <th>Keterangan Alasan</th>
                        <th>Lampiran</th>
                        <th>Status</th>
                        <th>Verifikator</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myPermissions as $perm)
                        <tr>
                            <td><strong>{{ \Carbon\Carbon::parse($perm->date)->translatedFormat('d F Y') }}</strong></td>
                            <td>
                                @if($perm->type == 'sick')
                                    <span class="badge badge-sick">Sakit</span>
                                @else
                                    <span class="badge badge-leave">Izin</span>
                                @endif
                            </td>
                            <td style="max-width: 250px; white-space: normal; word-wrap: break-word;">{{ $perm->description }}</td>
                            <td>
                                @if($perm->attachment)
                                    <a href="{{ asset('uploads/permissions/' . $perm->attachment) }}" target="_blank" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                        <i class="fa-solid fa-paperclip"></i> Lihat File
                                    </a>
                                @else
                                    <span style="color: var(--text-muted); font-size: 0.85rem;">Tidak Ada</span>
                                @endif
                            </td>
                            <td>
                                @if($perm->status == 'pending')
                                    <span class="badge badge-pending">Terkirim</span>
                                @elseif($perm->status == 'approved')
                                    <span class="badge badge-approved">Disetujui</span>
                                @else
                                    <span class="badge badge-rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($perm->approver)
                                    <span style="font-weight: 500; font-size: 0.9rem; color: var(--primary-color);">{{ $perm->approver->name }}</span>
                                @else
                                    <span style="color: var(--text-muted); font-style: italic; font-size: 0.85rem;">Belum diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum pernah mengajukan izin sakit/tidak masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
