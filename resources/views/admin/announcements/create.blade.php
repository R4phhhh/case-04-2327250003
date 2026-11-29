@extends('admin.layouts.app')

@section('title', 'Tambah Pengumuman')

@section('content')

<div class="card">

    <h2>Tambah Pengumuman</h2>

    <form action="{{ route('admin.announcements.store') }}"
          method="POST">

        @csrf

        <label>Judul Pengumuman</label>
        <input type="text" name="title" required>

        <label>Isi Pengumuman</label>
        <textarea name="content" rows="6" required></textarea>

        <label>Status Publikasi</label>
        <select name="is_published" required>
            <option value="0">Draft</option>
            <option value="1">Publikasikan</option>
        </select>

        <button type="submit">Simpan Pengumuman</button>

        <a href="{{ route('admin.announcements') }}" class="btn red">
            Kembali
        </a>

    </form>

</div>

@endsection