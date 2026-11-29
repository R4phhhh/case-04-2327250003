
@extends('admin.layouts.app')

@section('title', 'Kelola Kamar')

@section('content')

<h2>Kelola Kamar Hotel</h2>

<h3>Tambah Kamar</h3>

<form action="{{ route('admin.room.store') }}" method="POST">
    @csrf

    <label>Tipe Kamar</label>
    <select name="room_type_id" required>
        <option value="">Pilih Tipe Kamar</option>
        @foreach($roomTypes as $roomType)
            <option value="{{ $roomType->id }}">
                {{ $roomType->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Nomor Kamar</label>
    <input type="text" name="room_number"
           value="{{ old('room_number') }}" required>

    <br><br>

    <label>Lantai</label>
    <input type="number" name="floor" value="{{ old('floor') }}">

    <br><br>

    <label>Status</label>
    <select name="status" required>
        <option value="available">Tersedia</option>
        <option value="maintenance">Dalam Perbaikan</option>
        <option value="inactive">Tidak Aktif</option>
    </select>

    <br><br>

    <button type="submit">Tambah Kamar</button>
</form>

<hr>

<h3>Daftar Kamar</h3>

<table>
    <tr>
        <th>Nomor Kamar</th>
        <th>Tipe Kamar</th>
        <th>Lantai</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @forelse($rooms as $room)
        <tr>
            <td>{{ $room->room_number }}</td>
            <td>{{ $room->roomType->name }}</td>
            <td>{{ $room->floor ?? '-' }}</td>
            <td>{{ ucfirst($room->status) }}</td>
            <td>
                <form action="{{ route('admin.room.update', $room->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <select name="room_type_id" required>
                        @foreach($roomTypes as $roomType)
                            <option value="{{ $roomType->id }}"
                                {{ $room->room_type_id == $roomType->id ? 'selected' : '' }}>
                                {{ $roomType->name }}
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="room_number"
                           value="{{ $room->room_number }}" required>

                    <input type="number" name="floor"
                           value="{{ $room->floor }}">

                    <select name="status" required>
                        <option value="available"
                            {{ $room->status === 'available' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="maintenance"
                            {{ $room->status === 'maintenance' ? 'selected' : '' }}>
                            Dalam Perbaikan
                        </option>
                        <option value="inactive"
                            {{ $room->status === 'inactive' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    <button type="submit">Simpan</button>
                </form>

                <form action="{{ route('admin.room.delete', $room->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">Belum ada kamar.</td>
        </tr>
    @endforelse
</table>

@endsection