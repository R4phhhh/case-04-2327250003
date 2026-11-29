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

        <br><br>

        <label>Isi Pengumuman</label>
        <textarea name="content" rows="6" required>{{ old('content', $announcement->content) }}</textarea>

        <br><br>

        <label>Status Publikasi</label>
        <select name="is_published" required>
            <option value="0"
                {{ old('is_published', $announcement->is_published ? '1' : '0') == '0' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="1"
                {{ old('is_published', $announcement->is_published ? '1' : '0') == '1' ? 'selected' : '' }}>
                Publikasikan
            </option>
        </select>

        <br><br>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('admin.announcements') }}" class="btn red">
            Kembali
        </a>

    </form>

</div>

@endsection