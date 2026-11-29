@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')

<h2>Riwayat Pesanan</h2>

@forelse($orders as $order)

<div class="card">

    <h3>{{ $order->order_code }}</h3>

    <p>Tanggal: {{ $order->created_at->format('d-m-Y H:i') }}</p>

    <p>Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

    <p>Status Pesanan: <strong>{{ ucfirst($order->status) }}</strong></p>

    @if($order->admin_note)
        <p>Catatan Admin: {{ $order->admin_note }}</p>
    @endif

    <h4>Detail Produk</h4>

    <ul>
        @foreach($order->orderItems as $item)
            <li>
                {{ $item->product_name }}
                ({{ $item->quantity }} x
                Rp {{ number_format($item->price, 0, ',', '.') }})
            </li>
        @endforeach
    </ul>

    <h4>Status Pembayaran</h4>

    @forelse($order->payments as $payment)
        <p>
            {{ ucfirst($payment->status) }}
            — {{ $payment->payment_method }}
        </p>

        @if($payment->admin_note)
            <p>Catatan Admin: {{ $payment->admin_note }}</p>
        @endif
    @empty
        <p>Belum melakukan pembayaran.</p>
    @endforelse

    @if($order->status === 'accepted')
        <a href="{{ route('payment.create', $order->id) }}" class="btn">
            Konfirmasi Pembayaran
        </a>
    @endif

</div>

@empty

<div class="card">
    <p>Belum ada pesanan.</p>
</div>

@endforelse

@endsection