@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')

<h2>Daftar Produk</h2>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:20px;">

    @forelse($products as $product)

        <div class="card">

            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     style="width:100%; height:160px; object-fit:cover;">
            @endif

            <h3>{{ $product->name }}</h3>

            <p>{{ $product->category }}</p>

            <p>{{ $product->description }}</p>

            <h3>Rp {{ number_format($product->price, 0, ',', '.') }}</h3>

            @if($product->stock !== null)
                <p>Stok: {{ $product->stock }} {{ $product->unit }}</p>
            @endif

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf

                <label>Jumlah</label>
                <input type="number" name="quantity" value="1" min="1"
                       @if($product->stock !== null) max="{{ $product->stock }}" @endif>

                <button type="submit">Tambah ke Keranjang</button>
            </form>

        </div>

    @empty

        <p>Belum ada produk tersedia.</p>

    @endforelse

</div>

@endsection