@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h2>Dashboard Pengguna</h2>

<div class="card">
    <h3>Selamat datang, {{ $user->name }}!</h3>
    <p>Email: {{ $user->email }}</p>
    <p>Status akun: {{ ucfirst($user->status) }}</p>
</div>

<div class="card">
    <h3>Total Pesanan</h3>
    <h2>{{ $totalBookings }}</h2>
</div>

<div class="card">
    <h3>Pesanan Menunggu Verifikasi</h3>
    <h2>{{ $pendingBookings }}</h2>
</div>

@endsection