@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')

<div class="card">

    <a href="{{ route('bookings.show', $booking->id) }}"
       style="color: #263b5e; text-decoration: none;">
        ← Kembali ke Detail Pemesanan
    </a>

    <h2 style="color: #263b5e; margin-top: 20px;">
        Konfirmasi Pembayaran
    </h2>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <p>
        <strong>Kode Pemesanan:</strong>
        {{ $booking->booking_code }}
    </p>

    <p>
        <strong>Tipe Kamar:</strong>
        {{ $booking->bookingDetails->first()?->room?->roomType?->name ?? '-' }}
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

    <div style="background: #f4f6f9; padding: 18px; border-radius: 8px; margin: 20px 0;">
        <p style="margin: 0; color: #666;">Total Pembayaran</p>

        <h2 style="color: #16803c; margin-bottom: 0;">
            Rp{{ number_format($booking->total_price, 0, ',', '.') }}
        </h2>
    </div>

    <h3>Informasi Pembayaran</h3>

    <p style="color: #666;">
        Silakan lakukan transfer sesuai nominal pembayaran.
        Setelah itu, unggah bukti pembayaran untuk diverifikasi oleh Admin.
    </p>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('payment.store', $booking->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label><strong>Metode Pembayaran</strong></label>

        <select name="payment_method" required>
            <option value="">Pilih Metode Pembayaran</option>

            <option value="Transfer Bank"
                {{ old('payment_method') == 'Transfer Bank' ? 'selected' : '' }}>
                Transfer Bank
            </option>

            <option value="E-Wallet"
                {{ old('payment_method') == 'E-Wallet' ? 'selected' : '' }}>
                E-Wallet
            </option>
        </select>

        <label><strong>Bukti Pembayaran</strong></label>

        <input type="file"
               name="proof"
               accept=".jpg,.jpeg,.png"
               required>

        <small style="color: #777;">
            Format JPG, JPEG, atau PNG. Maksimal ukuran file 2 MB.
        </small>

        <div style="margin-top: 20px;">
            <button type="submit" style="width: 100%; background: #16803c;">
                Kirim Bukti Pembayaran
            </button>
        </div>

    </form>

</div>

@endsection