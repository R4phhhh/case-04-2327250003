<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $totalBookings = Booking::where('user_id', $user->id)
            ->count();

        $pendingBookings = Booking::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $latestBookings = Booking::where('user_id', $user->id)
            ->with('bookingDetails.room.roomType', 'payments')
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'user',
            'totalBookings',
            'pendingBookings',
            'latestBookings'
        ));
    }
}