<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Website Pemesanan')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        nav {
            background: #263b5e;
            padding: 16px 30px;
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a, nav button {
            color: white;
            text-decoration: none;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 15px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 18px;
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
            padding: 10px 16px;
            background: #263b5e;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .danger {
            background: #c0392b;
        }

        .success {
            color: #16803c;
        }

        .error {
            color: #c0392b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e9edf3;
        }
    </style>
</head>

<body>

@if(auth()->check())
<nav>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('products.index') }}">Produk</a>
    <a href="{{ route('cart.index') }}">Keranjang</a>
    <a href="{{ route('orders.index') }}">Pesanan</a>
    <a href="{{ route('announcements.index') }}">Pengumuman</a>

    <form action="{{ route('logout') }}" method="POST" style="margin-left:auto;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</nav>
@endif

<div class="container">

    @if(session('success'))
        <div class="card success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="card error">
            {{ session('error') }}
        </div>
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