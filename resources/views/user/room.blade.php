@extends('layouts.app')

@section('title', 'Daftar Kamar')

@section('content')

<div class="card">
    <h1 style="margin-top: 0; color: #263b5e;">Temukan Kamar Hotel</h1>
    <p style="color: #666;">
        Pilih tipe kamar yang sesuai dengan kebutuhan dan kenyamanan Anda.
    </p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">

    @forelse ($roomTypes as $roomType)

        <div class="card" style="padding: 0; overflow: hidden;">

            @if ($roomType->image)
                <img src="{{ asset('storage/' . $roomType->image) }}"
                     alt="{{ $roomType->name }}"
                     style="width: 100%; height: 200px; object-fit: cover;">
            @else
                <div style="height: 200px; background: #e9edf3; display: flex; align-items: center; justify-content: center; color: #718096;">
                    Gambar belum tersedia
                </div>
            @endif

            <div style="padding: 20px;">

                <h2 style="margin-top: 0; color: #263b5e;">
                    {{ $roomType->name }}
                </h2>

                <p style="color: #666; min-height: 45px;">
                    {{ $roomType->description }}
                </p>

                <p>
                    <strong>Kapasitas:</strong>
                    {{ $roomType->capacity }} orang
                </p>

                <p>
                    <strong>Tipe Tempat Tidur:</strong>
                    {{ $roomType->bed_type ?? '-' }}
                </p>

                <p>
                    <strong>Fasilitas:</strong>
                    {{ $roomType->facilities ?? '-' }}
                </p>

                <p style="font-size: 20px; font-weight: bold; color: #16803c;">
                    Rp{{ number_format($roomType->price_per_night, 0, ',', '.') }}
                    <span style="font-size: 13px; color: #777; font-weight: normal;">
                        / malam
                    </span>
                </p>

                <a href="{{ route('room.show', $roomType->id) }}"
                   class="btn"
                   style="width: 100%; text-align: center;">
                    Lihat Detail Kamar
                </a>

            </div>
        </div>

    @empty

        <div class="card">
            <p style="color: #777; text-align: center;">
                Belum ada tipe kamar yang tersedia.
            </p>
        </div>

    @endforelse

</div>

@endsection