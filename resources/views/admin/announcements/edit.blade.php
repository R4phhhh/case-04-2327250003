@extends('admin.layouts.app')

@section('title', 'Edit Pengumuman')

@section('content')

<div class="card">

    <h2>Edit Pengumuman</h2>

    <form action="{{ route('admin.announcements.update', $announcement->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Judul Pengumuman</label>
        <input type="text" name="title"
               value="{{ old('title', $announcement->title) }}" required>

        <label>Isi Pengumuman</label>
        <textarea name="content" rows="6" required>{{ old('content', $announcement->content) }}</textarea>

        <label>Status Publikasi</label>
        <select name="is_published" required>
            <option value="0"
                {{ !$announcement->is_published ? 'selected' : '' }}>
                Draft
            </option>

            <option value="1"
                {{ $announcement->is_published ? 'selected' : '' }}>
                Publikasikan
            </option>
        </select>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('admin.announcements') }}" class="btn red">
            Kembali
        </a>

    </form>

</div>

@endsection