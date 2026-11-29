@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')

<div class="card">

    <h2>Konfirmasi Pembayaran</h2>

    <p>Kode Pesanan: {{ $order->order_code }}</p>

    <p>
        Total Pembayaran:
        <strong>
            Rp {{ number_format($order->total_price, 0, ',', '.') }}
        </strong>
    </p>

    <form action="{{ route('payment.store', $order->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf

        <label>Metode Pembayaran</label>

        <select name="payment_method" required>
            <option value="">Pilih Metode Pembayaran</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="E-Wallet">E-Wallet</option>
            <option value="Tunai">Tunai</option>
        </select>

        <label>Bukti Pembayaran</label>

        <input type="file" name="proof" accept="image/*" required>

        <button type="submit">Kirim Bukti Pembayaran</button>

    </form>

</div>

@endsection