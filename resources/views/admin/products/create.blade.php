@extends('admin.layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="card">

    <h2>Tambah Produk</h2>

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Nama Produk</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Kategori</label>
        <input type="text" name="category" value="{{ old('category') }}">

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <label>Harga</label>
        <input type="number" name="price" min="0" step="0.01"
               value="{{ old('price') }}" required>

        <label>Stok</label>
        <input type="number" name="stock" min="0" value="{{ old('stock') }}">

        <label>Satuan</label>
        <input type="text" name="unit" placeholder="Contoh: pcs, kg, box">

        <label>Gambar Produk</label>
        <input type="file" name="image" accept="image/*">

        <label>Status</label>
        <select name="status" required>
            <option value="active">Aktif</option>
            <option value="inactive">Tidak Aktif</option>
        </select>

        <button type="submit">Simpan Produk</button>

        <a href="{{ route('admin.products') }}" class="btn red">
            Kembali
        </a>

    </form>

</div>

@endsection