@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="card">

    <h2>Edit Produk</h2>

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Nama Produk</label>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}" required>

        <label>Kategori</label>
        <input type="text" name="category"
               value="{{ old('category', $product->category) }}">

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>

        <label>Harga</label>
        <input type="number" name="price" min="0" step="0.01"
               value="{{ old('price', $product->price) }}" required>

        <label>Stok</label>
        <input type="number" name="stock" min="0"
               value="{{ old('stock', $product->stock) }}">

        <label>Satuan</label>
        <input type="text" name="unit"
               value="{{ old('unit', $product->unit) }}">

        @if($product->image)
            <p>Gambar saat ini:</p>
            <img src="{{ asset('storage/' . $product->image) }}"
                 width="120">
        @endif

        <label>Ganti Gambar</label>
        <input type="file" name="image" accept="image/*">

        <label>Status</label>
        <select name="status" required>
            <option value="active"
                {{ $product->status === 'active' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="inactive"
                {{ $product->status === 'inactive' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('admin.products') }}" class="btn red">
            Kembali
        </a>

    </form>

</div>

@endsection