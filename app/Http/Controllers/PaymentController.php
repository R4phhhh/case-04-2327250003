<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== 'accepted') {
            return back()->with('error', 'Pesanan belum diterima Admin.');
        }

        $pendingPayment = $order->payments()
            ->where('status', 'pending')
            ->exists();

        $acceptedPayment = $order->payments()
            ->where('status', 'accepted')
            ->exists();

        if ($pendingPayment || $acceptedPayment) {
            return back()->with('error', 'Pembayaran sedang diproses atau sudah diterima.');
        }

        return view('user.payment', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== 'accepted') {
            return back()->with('error', 'Pesanan belum diterima Admin.');
        }

        $alreadyPaid = $order->payments()
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($alreadyPaid) {
            return back()->with('error', 'Pembayaran sudah dikirim atau diterima.');
        }

        $request->validate([
            'payment_method' => 'required|string|max:100',
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('proof')->store('payment-proofs', 'public');

        $order->payments()->create([
            'payment_method' => $request->payment_method,
            'amount' => $order->total_price,
            'proof' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.');
    }
}