@extends('admin.layouts.app')

@section('title', 'Kelola Tipe Kamar')

@section('content')

<h2>Kelola Tipe Kamar</h2>

<a href="{{ route('admin.room-types.create') }}">
    <button>Tambah Tipe Kamar</button>
</a>

<br><br>

<table>
    <tr>
        <th>Nama Tipe Kamar</th>
        <th>Harga per Malam</th>
        <th>Kapasitas</th>
        <th>Jenis Kasur</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @forelse($roomTypes as $roomType)
        <tr>
            <td>{{ $roomType->name }}</td>
            <td>Rp {{ number_format($roomType->price_per_night, 0, ',', '.') }}</td>
            <td>{{ $roomType->capacity }} orang</td>
            <td>{{ $roomType->bed_type }}</td>
            <td>{{ ucfirst($roomType->status) }}</td>
            <td>
                <a href="{{ route('admin.room-types.edit', $roomType->id) }}">
                    <button>Edit</button>
                </a>

                <form action="{{ route('admin.room-types.delete', $roomType->id) }}"
                      method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('Yakin ingin menghapus tipe kamar ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">Belum ada tipe kamar.</td>
        </tr>
    @endforelse
</table>

@endsection