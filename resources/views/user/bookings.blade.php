@extends('layouts.app')

@section('title', 'Pemesanan Saya')

@section('content')

<div class="card">
    <h1 style="color: #263b5e; margin-top: 0;">Pemesanan Saya</h1>
    <p style="color: #666;">
        Berikut adalah daftar pemesanan kamar yang pernah Anda lakukan.
    </p>
</div>

@forelse ($bookings as $booking)

    <div class="card">

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <h3 style="color: #263b5e; margin: 0;">
                {{ $booking->booking_code }}
            </h3>

            @if ($booking->status === 'pending')
                <span style="background: #fff3cd; color: #856404; padding: 7px 12px; border-radius: 20px;">
                    Menunggu Persetujuan
                </span>
            @elseif ($booking->status === 'accepted')
                <span style="background: #d4edda; color: #155724; padding: 7px 12px; border-radius: 20px;">
                    Diterima
                </span>
            @elseif ($booking->status === 'rejected')
                <span style="background: #f8d7da; color: #721c24; padding: 7px 12px; border-radius: 20px;">
                    Ditolak
                </span>
            @elseif ($booking->status === 'cancelled')
                <span style="background: #e2e3e5; color: #383d41; padding: 7px 12px; border-radius: 20px;">
                    Dibatalkan
                </span>
            @else
                <span style="background: #d1ecf1; color: #0c5460; padding: 7px 12px; border-radius: 20px;">
                    {{ ucfirst($booking->status) }}
                </span>
            @endif
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 18px 0;">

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
            <strong>Durasi:</strong>
            {{ $booking->total_nights }} malam
        </p>

        <p>
            <strong>Total Harga:</strong>
            <span style="color: #16803c; font-weight: bold;">
                Rp{{ number_format($booking->total_price, 0, ',', '.') }}
            </span>
        </p>

        <p>
            <strong>Status Pembayaran:</strong>

            @php
                $payment = $booking->payments->sortByDesc('created_at')->first();
            @endphp

            @if (!$payment)
                <span style="color: #856404;">Belum melakukan pembayaran</span>
            @elseif ($payment->status === 'pending')
                <span style="color: #856404;">Menunggu verifikasi</span>
            @elseif ($payment->status === 'accepted')
                <span style="color: #155724;">Pembayaran diterima</span>
            @elseif ($payment->status === 'rejected')
                <span style="color: #721c24;">Pembayaran ditolak</span>
            @else
                {{ ucfirst($payment->status) }}
            @endif
        </p>

        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px;">

            <a href="{{ route('bookings.show', $booking->id) }}" class="btn">
                Detail Pemesanan
            </a>

            @if ($booking->status === 'accepted' && (!$payment || $payment->status === 'rejected'))
                <a href="{{ route('payment.create', $booking->id) }}"
                   class="btn"
                   style="background: #16803c;">
                    Bayar Sekarang
                </a>
            @endif

            @if ($booking->status === 'pending')
                <form action="{{ route('bookings.cancel', $booking->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pemesanan ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="danger">
                        Batalkan Pemesanan
                    </button>
                </form>
            @endif

        </div>

        @if ($booking->admin_note)
            <div style="background: #f4f6f9; padding: 12px; border-radius: 6px; margin-top: 18px;">
                <strong>Catatan Admin:</strong>
                <p style="margin-bottom: 0;">{{ $booking->admin_note }}</p>
            </div>
        @endif

    </div>

@empty

    <div class="card" style="text-align: center; padding: 40px;">
        <h3>Belum Ada Pemesanan</h3>
        <p style="color: #777;">
            Anda belum melakukan pemesanan kamar hotel.
        </p>

        <a href="{{ route('room.index') }}" class="btn">
            Cari Kamar
        </a>
    </div>

@endforelse

@endsection