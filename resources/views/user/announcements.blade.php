@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')

<div class="card">
    <h2 style="color: #263b5e; margin-top: 0;">
        Pengumuman Hotel
    </h2>

    <p style="color: #666;">
        Informasi terbaru mengenai layanan dan kegiatan hotel.
    </p>
</div>

@forelse($announcements as $announcement)

    <div class="card">

        <h3 style="color: #263b5e;">
            {{ $announcement->title }}
        </h3>

        <p style="line-height: 1.7; color: #555;">
            {{ $announcement->content }}
        </p>

        <small style="color: #888;">
            Dipublikasikan:
            {{ $announcement->published_at
                ? $announcement->published_at->format('d-m-Y H:i')
                : $announcement->created_at->format('d-m-Y H:i') }}
        </small>

    </div>

@empty

    <div class="card" style="text-align: center; padding: 35px;">
        <h3>Belum Ada Pengumuman</h3>

        <p style="color: #777;">
            Saat ini belum ada informasi atau pengumuman dari pihak hotel.
        </p>
    </div>

@endforelse

@endsection