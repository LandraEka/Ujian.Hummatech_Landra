<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Absensi Siswa') - Aplikasi Absensi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    @auth
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-wrapper">
            <a href="{{ url('/') }}" class="navbar-brand">
                <div class="logo-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <span>Absensi Siswa</span>
            </a>
            
            <ul class="nav-menu">
                @if(auth()->user()->isStudent())
                    <li>
                        <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-house"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('student.permission') }}" class="nav-link {{ request()->routeIs('student.permission') ? 'active' : '' }}">
                            <i class="fa-solid fa-envelope-open-text"></i> Izin & Sakit
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('student.history') }}" class="nav-link {{ request()->routeIs('student.history') ? 'active' : '' }}">
                            <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Absen
                        </a>
                    </li>
                @elseif(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                    <li>
                        <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teacher.permissions') }}" class="nav-link {{ request()->routeIs('teacher.permissions') ? 'active' : '' }}">
                            <i class="fa-solid fa-clipboard-question"></i> Persetujuan Izin
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teacher.recap') }}" class="nav-link {{ request()->routeIs('teacher.recap') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-invoice"></i> Rekap Absensi
                        </a>
                    </li>
                @endif
                
                <li>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
    @endauth

    <!-- Main Container -->
    <main class="app-container">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <ul style="margin: 0; padding-left: 1rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; {{ date('Y') }} Aplikasi <span>Absensi Siswa</span>. Dibuat dengan Kasih Sayang &amp; Laravel.</p>
    </footer>

    @yield('scripts')
</body>
</html>
