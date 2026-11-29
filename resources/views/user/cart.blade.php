@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')

<h2>Keranjang Belanja</h2>

@if(count($cart) > 0)

<table>
    <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
        <th>Aksi</th>
    </tr>

    @php $total = 0; @endphp

    @foreach($cart as $item)

        @php
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        @endphp

        <tr>
            <td>{{ $item['name'] }}</td>

            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>

            <td>
                <form action="{{ route('cart.update', $item['id']) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <input type="number" name="quantity"
                           value="{{ $item['quantity'] }}" min="1"
                           style="width:80px;">

                    <button type="submit">Update</button>
                </form>
            </td>

            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>

            <td>
                <form action="{{ route('cart.remove', $item['id']) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="danger">Hapus</button>
                </form>
            </td>
        </tr>

    @endforeach

</table>

<div class="card">
    <h3>Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <button type="submit">Buat Pesanan</button>
    </form>
</div>

@else

<div class="card">
    <p>Keranjang masih kosong.</p>
    <a href="{{ route('products.index') }}" class="btn">Lihat Produk</a>
</div>

@endif

@endsection