<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    @vite([
        'resources/css/app.css',
        'resources/css/hotel.css',
        'resources/js/app.js'
    ])
</head>
<body>

<div class="admin-wrapper">

    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            GRAND<span>STAY.</span>
        </a>

        <div class="sidebar-label">Menu Utama</div>

        <nav class="admin-menu">
            <a href="{{ route('admin.dashboard') }}">◈ Dashboard</a>
            <a href="{{ route('admin.registrations') }}">♙ Pendaftaran</a>
            <a href="{{ route('admin.room') }}">▦ Data Kamar</a>
            <a href="{{ route('admin.room-types') }}">▤ Tipe Kamar</a>
            <a href="{{ route('admin.bookings') }}">▣ Pemesanan</a>
            <a href="{{ route('admin.payments') }}">▧ Pembayaran</a>
            <a href="{{ route('admin.announcements') }}">▤ Pengumuman</a>
        </nav>

        <div class="sidebar-label">Akun</div>

        <nav class="admin-menu">
            <a href="{{ url('/') }}">↗ Lihat Website</a>
        </nav>

    </aside>

    <div class="admin-main">

        <header class="admin-topbar">
            <strong>@yield('title', 'Dashboard Admin')</strong>

            <form action="{{ route('admin.logout') }}" method="POST" style="margin:0">
                @csrf
                <button type="submit" class="btn-danger btn-sm">Keluar</button>
            </form>
        </header>

        <main class="admin-content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>