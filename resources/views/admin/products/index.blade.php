@extends('admin.layouts.app')

@section('title', 'Manajemen Produk')

@section('content')

<h2>Manajemen Produk</h2>

<a href="{{ route('admin.products.create') }}" class="btn">
    + Tambah Produk
</a>

<br><br>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @forelse($products as $product)
        <tr>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         width="70">
                @else
                    -
                @endif
            </td>

            <td>{{ $product->name }}</td>
            <td>{{ $product->category ?? '-' }}</td>
            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
            <td>{{ $product->stock ?? 'Tidak dibatasi' }}</td>
            <td>{{ ucfirst($product->status) }}</td>

            <td>
                <div class="actions">
                    <a href="{{ route('admin.products.edit', $product->id) }}"
                       class="btn orange">Edit</a>

                    <form action="{{ route('admin.products.delete', $product->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="red">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">Belum ada produk.</td>
        </tr>
    @endforelse
</table>

@endsection