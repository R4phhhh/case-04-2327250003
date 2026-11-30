<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Payment;
use App\Notifications\GrandstayDatabaseNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyAdminsOfPayment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $paymentId
    ) {}

    public function handle(): void
    {
        $payment = Payment::with('booking.user')->find($this->paymentId);

        if (!$payment) {
            return;
        }

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new GrandstayDatabaseNotification([
                'title' => 'Pembayaran Baru',
                'message' => 'Pelanggan '.$payment->booking->user->name.' mengirim bukti pembayaran '.$payment->booking->booking_code,
                'type' => 'payment',
                'url' => route('admin.payments'),
            ]));
        }
    }
}