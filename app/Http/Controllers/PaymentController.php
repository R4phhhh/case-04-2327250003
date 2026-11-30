<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Events\PaymentSubmitted;
use App\Jobs\NotifyAdminsOfPayment;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        if ($booking->status !== 'accepted') {
            return back()->with('error', 'Pemesanan belum diterima Admin.');
        }

        $alreadyPaid = $booking->payments()
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($alreadyPaid) {
            return back()->with('error', 'Pembayaran sedang diproses atau sudah diterima.');
        }

        return view('user.payment', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        if ($booking->status !== 'accepted') {
            return back()->with('error', 'Pemesanan belum diterima Admin.');
        }

        $request->validate([
            'payment_method' => 'required|in:Transfer Bank,E-Wallet',
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('proof')
            ->store('payment-proofs', 'public');

        try {
            $payment = DB::transaction(function () use ($booking, $request, $path) {

                $lockedBooking = Booking::where('id', $booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedBooking->status !== 'accepted') {
                    throw new \Exception('Pemesanan belum diterima Admin.');
                }

                $alreadyPaid = $lockedBooking->payments()
                    ->whereIn('status', ['pending', 'accepted'])
                    ->exists();

                if ($alreadyPaid) {
                    throw new \Exception('Pembayaran sudah dikirim atau diterima.');
                }

                return $lockedBooking->payments()->create([
                    'payment_method' => $request->payment_method,
                    'amount' => $lockedBooking->total_price,
                    'proof' => $path,
                    'status' => 'pending',
                ]);
            });

        } catch (\Exception $e) {
            Storage::disk('public')->delete($path);

            return back()->with('error', $e->getMessage());
        }

        // Notifikasi admin diproses melalui queue
        NotifyAdminsOfPayment::dispatch($payment->id);

        // Kirim event real-time kepada admin
        event(new PaymentSubmitted(
            $payment->id,
            $booking->booking_code
        ));

        return redirect()->route('bookings.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.');
    }

    public function showProof($paymentId)
    {
        $payment = \App\Models\Payment::with('booking')
            ->findOrFail($paymentId);

        $user = auth()->user();

        $isAdmin = $user && strtolower(trim($user->role)) === 'admin';

        $isOwner = $user && $payment->booking->user_id == $user->id;

        // Admin atau pemilik booking boleh melihat bukti pembayaran
        abort_unless(
            $user->role === 'admin' ||
            $payment->booking->user_id === $user->id,
            403
        );

        // Periksa file pada disk public Laravel
        if (!Storage::disk('public')->exists($payment->proof)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        // Kirim file gambar langsung ke browser
        return Storage::disk('public')->response($payment->proof);
    }
}