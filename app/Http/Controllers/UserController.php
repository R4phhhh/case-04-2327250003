<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $totalOrders = $user->orders()->count();

        $pendingOrders = $user->orders()
            ->where('status', 'pending')
            ->count();

        return view('user.dashboard', compact(
            'user',
            'totalOrders',
            'pendingOrders'
        ));
    }
}