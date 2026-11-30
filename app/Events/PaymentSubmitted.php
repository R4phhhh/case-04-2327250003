<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentSubmitted implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public int $paymentId,
        public string $bookingCode
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'payment.submitted';
    }

    public function broadcastWith(): array
    {
        return [
            'payment_id' => $this->paymentId,
            'message' => 'Bukti pembayaran baru diterima untuk '.$this->bookingCode,
        ];
    }
}