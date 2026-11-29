@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="card">
    <h2>Login Pengguna</h2>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>Belum memiliki akun? <a href="{{ route('register') }}">Registrasi</a></p>
</div>

@endsection