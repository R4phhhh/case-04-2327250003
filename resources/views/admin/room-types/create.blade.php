@extends('admin.layouts.app')

@section('title', 'Tambah Tipe Kamar')

@section('content')

<h2>Tambah Tipe Kamar</h2>

<form action="{{ route('admin.room-types.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <label>Nama Tipe Kamar</label>
    <input type="text" name="name" value="{{ old('name') }}" required>

    <br><br>

    <label>Deskripsi</label>
    <textarea name="description" required>{{ old('description') }}</textarea>

    <br><br>

    <label>Harga per Malam</label>
    <input type="number" name="price_per_night"
           value="{{ old('price_per_night') }}" min="0" required>

    <br><br>

    <label>Kapasitas (orang)</label>
    <input type="number" name="capacity"
           value="{{ old('capacity') }}" min="1" required>

    <br><br>

    <label>Jenis Kasur</label>
    <input type="text" name="bed_type"
           value="{{ old('bed_type') }}" required>

    <br><br>

    <label>Fasilitas</label>
    <textarea name="facilities"
              placeholder="Contoh: AC, WiFi, TV, Kamar Mandi">{{ old('facilities') }}</textarea>

    <br><br>

    <label>Foto Kamar</label>
    <input type="file" name="image" accept="image/*">

    <br><br>

    <label>Status</label>
    <select name="status" required>
        <option value="active">Aktif</option>
        <option value="inactive">Tidak Aktif</option>
    </select>

    <br><br>

    <button type="submit">Simpan</button>
    <a href="{{ route('admin.room-types') }}">Kembali</a>

</form>

@endsection