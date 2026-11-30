<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hotel Reservation')</title>
    @vite([
        'resources/css/app.css',
        'resources/css/hotel.css',
        'resources/js/app.js'
    ])
</head>
<body>
<nav class="user-navbar">
    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="brand">
        GRAND<span>STAY.</span>
    </a>

    <div class="user-nav-links">
        @auth
            @if(Route::has('dashboard'))
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @endif

            @if(Route::has('room.index'))
                <a href="{{ route('room.index') }}">Kamar</a>
            @endif

            @if(Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}">Pemesanan</a>
            @endif

            @if(Route::has('announcements.index'))
                <a href="{{ route('announcements.index') }}">Pengumuman</a>
            @endif

            <form action="{{ route('logout') }}" method="POST" style="margin:0">
                @csrf
                <button type="submit" class="btn-gold">Keluar</button>
            </form>
        @else
            @if(Route::has('login'))
                <a href="{{ route('login') }}">Masuk</a>
            @endif

            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-gold">Daftar</a>
            @endif
        @endauth
    </div>
</nav>

<main class="page-container">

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

<footer class="user-footer">
    <div class="brand">GRAND<span>STAY.</span></div>
    <p>Pengalaman menginap yang nyaman dan berkesan.</p>
    <small>&copy; {{ date('Y') }} GrandStay Hotel. All rights reserved.</small>
</footer>

@auth
<script>
    window.grandstayUser = @json([
        'id' => auth()->id(),
        'role' => auth()->user()->role,
    ]);
</script>
@endauth

</body>
</html>