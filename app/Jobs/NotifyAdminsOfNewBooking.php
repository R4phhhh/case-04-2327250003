<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Booking;
use App\Notifications\GrandstayDatabaseNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyAdminsOfNewBooking implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $bookingId
    ) {}

    public function handle(): void
    {
        $booking = Booking::with('user')->find($this->bookingId);

        if (!$booking) {
            return;
        }

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new GrandstayDatabaseNotification([
                'title' => 'Pemesanan Baru',
                'message' => 'Pelanggan '.$booking->user->name.' melakukan pemesanan '.$booking->booking_code,
                'type' => 'booking',
                'url' => route('admin.bookings'),
            ]));
        }
    }
}