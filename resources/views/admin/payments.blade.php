@extends('admin.layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')

<h2>Verifikasi Pembayaran</h2>

@forelse($payments as $payment)

<div class="card">

    <h3>{{ $payment->order->order_code }}</h3>

    <p>Pengguna: {{ $payment->order->user->name }}</p>

    <p>Metode: {{ $payment->payment_method }}</p>

    <p>
        Jumlah:
        Rp {{ number_format($payment->amount, 0, ',', '.') }}
    </p>

    <p>Status: <strong>{{ ucfirst($payment->status) }}</strong></p>

    <p>
        <a href="{{ asset('storage/' . $payment->proof) }}"
           target="_blank">
            Lihat Bukti Pembayaran
        </a>
    </p>

    @if($payment->admin_note)
        <p>Catatan: {{ $payment->admin_note }}</p>
    @endif

    @if($payment->status === 'pending')

        <form action="{{ route('admin.payments.update', $payment->id) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <textarea name="admin_note"
                      placeholder="Catatan Admin"></textarea>

            <button name="status" value="accepted" class="green">
                Terima Pembayaran
            </button>

            <button name="status" value="rejected" class="red">
                Tolak Pembayaran
            </button>

        </form>

    @endif

</div>

@empty

<div class="card">Belum ada pembayaran.</div>

@endforelse

@endsection