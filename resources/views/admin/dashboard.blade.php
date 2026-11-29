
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
        <h3>Total Tipe Kamar</h3>
        <h2>{{ $totalRoomTypes }}</h2>
    </div>

    <div class="card">
        <h3>Total Kamar</h3>
        <h2>{{ $totalRooms }}</h2>
    </div>

    <div class="card">
        <h3>Total Pemesanan</h3>
        <h2>{{ $totalBookings }}</h2>
    </div>

    <div class="card">
        <h3>Pemesanan Pending</h3>
        <h2>{{ $pendingBookings }}</h2>
    </div>

    <div class="card">
        <h3>Pembayaran Pending</h3>
        <h2>{{ $pendingPayments }}</h2>
    </div>

</div>

@endsection