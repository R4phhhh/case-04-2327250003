@extends('admin.layouts.app')

@section('title', 'Kelola Pemesanan')

@section('content')

<h2>Kelola Pemesanan Kamar</h2>

<table>
    <tr>
        <th>Kode Pemesanan</th>
        <th>Pengguna</th>
        <th>Tipe Kamar</th>
        <th>Nomor Kamar</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Total</th>
        <th>Status</th>
        <th>Catatan Admin</th>
        <th>Aksi</th>
    </tr>

    @forelse($bookings as $booking)
        <tr>
            <td>{{ $booking->booking_code }}</td>
            <td>{{ $booking->user->name }}</td>
            <td>
                @foreach($booking->bookingDetails as $detail)
                    {{ $detail->room->roomType->name }}<br>
                @endforeach
            </td>
            <td>
                @foreach($booking->bookingDetails as $detail)
                    {{ $detail->room->room_number }}<br>
                @endforeach
            </td>
            <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d-m-Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('d-m-Y') }}</td>
            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            <td>{{ ucfirst($booking->status) }}</td>
            <td>{{ $booking->admin_note ?? '-' }}</td>

            <td>
                @if($booking->status === 'pending')
                    <form action="{{ route('admin.bookings.update', $booking->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <textarea name="admin_note"
                                  placeholder="Catatan Admin">{{ $booking->admin_note }}</textarea>

                        <button type="submit" name="status" value="accepted">
                            Terima
                        </button>

                        <button type="submit" name="status" value="rejected">
                            Tolak
                        </button>
                    </form>
                @else
                    Sudah diproses
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="10">Belum ada pemesanan.</td>
        </tr>
    @endforelse
</table>

@endsection