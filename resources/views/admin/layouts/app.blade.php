<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        nav {
            background: #263b5e;
            padding: 18px 25px;
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        nav a, nav button {
            color: white;
            text-decoration: none;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #00000010;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #263b5e;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .green { background: #198754; }
        .red { background: #c0392b; }
        .orange { background: #e67e22; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }

        th { background: #e9edf3; }

        .success { color: #198754; }
        .error { color: #c0392b; }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>

<nav>
    <strong style="color:white;">ADMIN PANEL</strong>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.registrations') }}">Pendaftaran</a>
    <a href="{{ route('admin.products') }}">Produk</a>
    <a href="{{ route('admin.orders') }}">Pesanan</a>
    <a href="{{ route('admin.payments') }}">Pembayaran</a>
    <a href="{{ route('admin.announcements') }}">Pengumuman</a>

    <form action="{{ route('admin.logout') }}" method="POST" style="margin-left:auto;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</nav>

<div class="container">

    @if(session('success'))
        <div class="card success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="card error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="card error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>