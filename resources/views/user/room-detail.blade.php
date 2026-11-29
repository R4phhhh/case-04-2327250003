@extends('layouts.app')

@section('title', 'Detail Kamar')

@section('content')

<div class="card">

    <a href="{{ route('room.index') }}"
       style="color: #263b5e; text-decoration: none;">
        ← Kembali ke Daftar Kamar
    </a>

    <div style="margin-top: 20px;">

        @if ($roomType->image)
            <img
                src="{{ asset('storage/' . $roomType->image) }}"
                alt="{{ $roomType->name }}"
                loading="eager"
                decoding="async"
                style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 10px;"
            >
        @else
            <div style="height: 300px; background: #e9edf3; display: flex; align-items: center; justify-content: center; border-radius: 10px; color: #718096;">
                Gambar belum tersedia
            </div>
        @endif

        <h1 style="color: #263b5e; margin-bottom: 10px;">
            {{ $roomType->name }}
        </h1>

        <p style="color: #666; line-height: 1.7;">
            {{ $roomType->description }}
        </p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">

        <h3>Informasi Kamar</h3>

        <p>
            <strong>Kapasitas:</strong>
            {{ $roomType->capacity }} orang
        </p>

        <p>
            <strong>Tipe Tempat Tidur:</strong>
            {{ $roomType->bed_type ?? '-' }}
        </p>

        <p>
            <strong>Fasilitas:</strong>
            {{ $roomType->facilities ?? '-' }}
        </p>

        <p>
            <strong>Jumlah Kamar:</strong>
            {{ $roomType->rooms->where('status', 'available')->count() }} kamar tersedia secara umum
        </p>

        <h2 style="color: #16803c;">
            Rp{{ number_format($roomType->price_per_night, 0, ',', '.') }}
            <span style="font-size: 14px; color: #777; font-weight: normal;">
                / malam
            </span>
        </h2>

        <a href="{{ route('bookings.create', $roomType->id) }}"
           class="btn"
           style="margin-top: 15px;">
            Pesan Kamar
        </a>

    </div>
</div>

@endsection