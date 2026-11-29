@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')

<div class="card">

    <a href="{{ route('bookings.index') }}"
       style="color: #263b5e; text-decoration: none;">
        ← Kembali ke Pemesanan Saya
    </a>

    <h1 style="color: #263b5e; margin-top: 20px;">
        Detail Pemesanan
    </h1>

    <h3>{{ $booking->booking_code }}</h3>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <h3>Informasi Pemesanan</h3>

    <p>
        <strong>Nama Pemesan:</strong>
        {{ $booking->user->name }}
    </p>

    <p>
        <strong>Tipe Kamar:</strong>
        {{ $booking->bookingDetails->first()?->room?->roomType?->name ?? '-' }}
    </p>

    <p>
        <strong>Nomor Kamar:</strong>
        {{ $booking->bookingDetails->first()?->room?->room_number ?? '-' }}
    </p>

    <p>
        <strong>Check-in:</strong>
        {{ $booking->check_in->format('d/m/Y') }}
    </p>

    <p>
        <strong>Check-out:</strong>
        {{ $booking->check_out->format('d/m/Y') }}
    </p>

    <p>
        <strong>Durasi Menginap:</strong>
        {{ $booking->total_nights }} malam
    </p>

    <p>
        <strong>Total Harga:</strong>
        <span style="color: #16803c; font-weight: bold;">
            Rp{{ number_format($booking->total_price, 0, ',', '.') }}
        </span>
    </p>

    <p>
        <strong>Status Pemesanan:</strong>
        {{ ucfirst($booking->status) }}
    </p>

    @if ($booking->admin_note)
        <div style="background: #f4f6f9; padding: 15px; border-radius: 8px; margin-top: 20px;">
            <strong>Catatan Admin:</strong>
            <p style="margin-bottom: 0;">{{ $booking->admin_note }}</p>
        </div>
    @endif

</div>

{{-- INFORMASI PEMBAYARAN --}}
<div class="card">

    <h3 style="color: #263b5e; margin-top: 0;">
        Informasi Pembayaran
    </h3>

    @forelse ($booking->payments as $payment)

        <div style="border-bottom: 1px solid #eee; padding: 15px 0;">

            <p>
                <strong>Metode Pembayaran:</strong>
                {{ $payment->payment_method }}
            </p>

            <p>
                <strong>Jumlah:</strong>
                Rp{{ number_format($payment->amount, 0, ',', '.') }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ ucfirst($payment->status) }}
            </p>

            @if ($payment->proof)
                <p><strong>Bukti Pembayaran:</strong></p>

                <img src="{{ route('payment.proof', $payment->id) }}"
                    alt="Bukti Pembayaran"
                    style="width: 200px; height: auto;">
            @endif

            @if ($payment->admin_note)
                <p>
                    <strong>Catatan Admin:</strong>
                    {{ $payment->admin_note }}
                </p>
            @endif

        </div>

    @empty

        <p style="color: #777;">
            Belum ada pembayaran untuk pemesanan ini.
        </p>

    @endforelse

    @if ($booking->status === 'accepted' &&
        !$booking->payments->contains(fn($payment) => in_array($payment->status, ['pending', 'accepted'])))

        <a href="{{ route('payment.create', $booking->id) }}"
           class="btn"
           style="background: #16803c; margin-top: 15px;">
            Lakukan Pembayaran
        </a>

    @endif

</div>

@endsection