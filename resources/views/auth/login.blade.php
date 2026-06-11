@extends('layouts.app')

@section('title', 'Masuk Aplikasi')

@section('content')
<div class="login-page">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h2>Absensi Siswa</h2>
            <p>Silakan masuk menggunakan akun Anda</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="login_id" class="form-label">Email atau Nomor Induk (NIP/NISN)</label>
                <input type="text" name="login_id" id="login_id" class="form-control" placeholder="nama@absensi.com atau 1001110001" value="{{ old('login_id') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1rem; margin-bottom: 1.5rem;">
                <input type="checkbox" name="remember" id="remember" style="accent-color: var(--primary-color); width: 16px; height: 16px; cursor: pointer;">
                <label for="remember" style="font-size: 0.875rem; color: var(--text-muted); cursor: pointer; font-weight: 500;">Ingat Saya</label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk Sekarang
            </button>
        </form>

    </div>
</div>
@endsection
