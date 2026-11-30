<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Channel khusus admin
Broadcast::channel('admin', function (User $user) {
    return $user->role === 'admin';
});

// Channel khusus pelanggan
Broadcast::channel('user.{userId}', function (User $user, int $userId) {
    return $user->id === $userId;
});