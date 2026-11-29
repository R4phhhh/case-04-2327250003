@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<h2>Dashboard Admin</h2>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px;">

    <div class="card">
        <h3>Total Pengguna</h3>
        <h2>{{ $totalUsers }}</h2>
    </div>

    <div class="card">
        <h3>Pendaftaran Pending</h3>
        <h2>{{ $pendingUsers }}</h2>
    </div>

    <div class="card">
        <h3>Total Produk</h3>
        <h2>{{ $totalProducts }}</h2>
    </div>

    <div class="card">
        <h3>Total Pesanan</h3>
        <h2>{{ $totalOrders }}</h2>
    </div>

    <div class="card">
        <h3>Pesanan Pending</h3>
        <h2>{{ $pendingOrders }}</h2>
    </div>

    <div class="card">
        <h3>Pembayaran Pending</h3>
        <h2>{{ $pendingPayments }}</h2>
    </div>

</div>

@endsection