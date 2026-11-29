@extends('admin.layouts.app')

@section('title', 'Verifikasi Pendaftaran')

@section('content')

<h2>Verifikasi Pendaftaran Pengguna</h2>

<table>
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Status</th>
        <th>Catatan</th>
        <th>Aksi</th>
    </tr>

    @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ ucfirst($user->status) }}</td>
            <td>{{ $user->admin_note ?? '-' }}</td>

            <td>
                @if($user->status === 'pending')
                    <form action="{{ route('admin.registrations.update', $user->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <textarea name="admin_note"
                                  placeholder="Catatan Admin"></textarea>

                        <button name="status" value="accepted" class="green">
                            Terima
                        </button>

                        <button name="status" value="rejected" class="red">
                            Tolak
                        </button>
                    </form>
                @else
                    Sudah diverifikasi
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">Belum ada pendaftaran.</td>
        </tr>
    @endforelse
</table>

@endsection