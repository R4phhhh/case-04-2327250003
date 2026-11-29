@extends('admin.layouts.app')

@section('title', 'Edit Tipe Kamar')

@section('content')

<h2>Edit Tipe Kamar</h2>

<form action="{{ route('admin.room-types.update', $roomType->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <label>Nama Tipe Kamar</label>
    <input type="text" name="name"
           value="{{ old('name', $roomType->name) }}" required>

    <br><br>

    <label>Deskripsi</label>
    <textarea name="description" required>{{ old('description', $roomType->description) }}</textarea>

    <br><br>

    <label>Harga per Malam</label>
    <input type="number" name="price_per_night"
           value="{{ old('price_per_night', $roomType->price_per_night) }}"
           min="0" required>

    <br><br>

    <label>Kapasitas (orang)</label>
    <input type="number" name="capacity"
           value="{{ old('capacity', $roomType->capacity) }}"
           min="1" required>

    <br><br>

    <label>Jenis Kasur</label>
    <input type="text" name="bed_type"
           value="{{ old('bed_type', $roomType->bed_type) }}" required>

    <br><br>

    <label>Fasilitas</label>
    <textarea name="facilities">{{ old('facilities', $roomType->facilities) }}</textarea>

    <br><br>

    <label>Foto Kamar Saat Ini</label><br>

    @if($roomType->image)
        <img src="{{ asset('storage/' . $roomType->image) }}"
             width="200" alt="Foto kamar">
        <br><br>
    @else
        Belum ada foto.
        <br><br>
    @endif

    <label>Ganti Foto Kamar</label>
    <input type="file" name="image" accept="image/*">

    <br><br>

    <label>Status</label>
    <select name="status" required>
        <option value="active" {{ $roomType->status === 'active' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="inactive" {{ $roomType->status === 'inactive' ? 'selected' : '' }}>
            Tidak Aktif
        </option>
    </select>

    <br><br>

    <button type="submit">Simpan Perubahan</button>
    <a href="{{ route('admin.room-types') }}">Kembali</a>

</form>

@endsection