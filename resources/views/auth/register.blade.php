@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')

<div class="card">
    <h2>Registrasi Pengguna</h2>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        @error('email')
            <div class="alert alert-danger">
                {{ $message }}
            </div>
        @enderror

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah memiliki akun? <a href="{{ route('login') }}">Login</a></p>
</div>

@endsection