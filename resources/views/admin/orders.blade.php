@extends('admin.layouts.app')

@section('title', 'Verifikasi Pesanan')

@section('content')

<h2>Verifikasi Pesanan</h2>

@forelse($orders as $order)

<div class="card">

    <h3>{{ $order->order_code }}</h3>

    <p>Nama Pengguna: {{ $order->user->name }}</p>
    <p>Email: {{ $order->user->email }}</p>

    <p>
        Total:
        Rp {{ number_format($order->total_price, 0, ',', '.') }}
    </p>

    <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>

    <h4>Detail Produk</h4>

    @foreach($order->orderItems as $item)
        <p>
            {{ $item->product_name }} -
            {{ $item->quantity }} x
            Rp {{ number_format($item->price, 0, ',', '.') }}
        </p>
    @endforeach

    @if($order->admin_note)
        <p>Catatan: {{ $order->admin_note }}</p>
    @endif

    @if($order->status === 'pending')
        <form action="{{ route('admin.orders.update', $order->id) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <textarea name="admin_note"
                      placeholder="Catatan Admin"></textarea>

            <button name="status" value="accepted" class="green">
                Terima Pesanan
            </button>

            <button name="status" value="rejected" class="red">
                Tolak Pesanan
            </button>

        </form>
    @endif

</div>

@empty

<div class="card">Belum ada pesanan.</div>

@endforelse

@endsection