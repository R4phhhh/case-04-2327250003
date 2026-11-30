<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

    </aside>

    <div class="admin-main">

        <header class="admin-topbar">
            @php
                $adminUnreadCount = auth()->user()->unreadNotifications()->count();

                $adminLatestNotifications = auth()->user()
                    ->notifications()
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp

            <details class="admin-notification-menu">

                <summary>
                    🔔 Notifikasi

                    <span class="notification-count">
                        {{ $adminUnreadCount }}
                    </span>
                </summary>

                <div class="admin-notification-list">

                    @forelse($adminLatestNotifications as $notification)

                        <div class="admin-notification-item">

                            <strong>
                                {{ $notification->data['title'] ?? 'Notifikasi' }}
                            </strong>

                            <p>
                                {{ $notification->data['message'] ?? '' }}
                            </p>

                            @if(!$notification->read_at)

                                <form method="POST"
                                    action="{{ route('admin.notifications.read', $notification->id) }}">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-secondary btn-sm">
                                        Tandai dibaca
                                    </button>

                                </form>

                            @endif

                        </div>

                    @empty

                        <p>Belum ada notifikasi.</p>

                    @endforelse

                </div>

            </details>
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

<script>
    window.grandstayUser = @json([
        'id' => auth()->id(),
        'role' => auth()->user()->role,
    ]);
</script>

</body>
</html>