@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')

<h2>Pengumuman</h2>

@forelse($announcements as $announcement)

<div class="card">

    <h3>{{ $announcement->title }}</h3>

    <p>{{ $announcement->content }}</p>

    <small>
        Dipublikasikan:
        {{ $announcement->published_at->format('d-m-Y H:i') }}
    </small>

</div>

@empty

<div class="card">
    <p>Belum ada pengumuman.</p>
</div>

@endforelse

@endsection