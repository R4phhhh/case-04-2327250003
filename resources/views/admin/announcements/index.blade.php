@extends('admin.layouts.app')

@section('title', 'Manajemen Pengumuman')

@section('content')

<h2>Manajemen Pengumuman</h2>

<a href="{{ route('admin.announcements.create') }}" class="btn">
    + Tambah Pengumuman
</a>

<br><br>

<table>
    <tr>
        <th>Judul</th>
        <th>Isi</th>
        <th>Status</th>
        <th>Tanggal Publikasi</th>
        <th>Aksi</th>
    </tr>

    @forelse($announcements as $announcement)
        <tr>
            <td>{{ $announcement->title }}</td>
            <td>{{ $announcement->content }}</td>

            <td>
                {{ $announcement->is_published ? 'Dipublikasikan' : 'Draft' }}
            </td>

            <td>
                {{ $announcement->published_at
                    ? $announcement->published_at->format('d-m-Y H:i')
                    : '-' }}
            </td>

            <td>
                <div class="actions">

                    <a href="{{ route('admin.announcements.edit', $announcement->id) }}"
                       class="btn orange">
                        Edit
                    </a>

                    <form action="{{ route('admin.announcements.delete', $announcement->id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus pengumuman ini?')">

                        @csrf
                        @method('DELETE')

                        <button class="red">Hapus</button>

                    </form>

                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">Belum ada pengumuman.</td>
        </tr>
    @endforelse

</table>

@endsection