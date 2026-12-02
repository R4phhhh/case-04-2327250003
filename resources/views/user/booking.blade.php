@extends('layouts.app')

@section('title', 'Pemesanan Kamar')

@section('content')

<div class="card">

    <a href="{{ route('room.show', $roomType->id) }}"
       style="color: #263b5e; text-decoration: none;">
        ← Kembali ke Detail Kamar
    </a>

    <h1 style="color: #263b5e; margin-top: 20px;">
        Form Pemesanan Kamar
    </h1>

    <h3>{{ $roomType->name }}</h3>

    <p style="color: #16803c; font-size: 18px; font-weight: bold;">
        Rp{{ number_format($roomType->price_per_night, 0, ',', '.') }} / malam
    </p>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <h3>Informasi Menginap</h3>

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">

        <label for="room_id"><strong>Pilih Nomor Kamar</strong></label>

        <select name="room_id" id="room_id" required>
            <option value="">-- Pilih Kamar --</option>

            @foreach ($availableRooms as $room)
                <option value="{{ $room->id }}">
                    Kamar {{ $room->room_number }}
                    @if ($room->floor)
                        - Lantai {{ $room->floor }}
                    @endif
                </option>
            @endforeach
        </select>

        @if ($availableRooms->isEmpty())
            <p style="color: red;">
                Belum ada kamar tersedia untuk tanggal tersebut.
            </p>
        @endif

        <label for="check_in"><strong>Tanggal Check-in</strong></label>
        <input
            type="date"
            id="check_in"
            name="check_in"
            value="{{ $checkIn ?? '' }}"
            min="{{ now()->format('Y-m-d') }}"
            required
        >

        <label for="check_out"><strong>Tanggal Check-out</strong></label>
        <input
            type="date"
            id="check_out"
            name="check_out"
            value="{{ $checkOut ?? '' }}"
            min="{{ $checkIn ? \Carbon\Carbon::parse($checkIn)->addDay()->format('Y-m-d') : now()->addDay()->format('Y-m-d') }}"
            required
        >

        @error('check_out')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror

        <button type="submit" style="width: 100%; margin-top: 15px;">
            Konfirmasi Pemesanan
        </button>
    </form>

</div>

@endsection