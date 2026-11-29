<?php

namespace App\Http\Controllers;

use App\Models\RoomType;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::where('status', 'active')
            ->with('rooms')
            ->latest()
            ->get();

        return view('user.room', compact('roomTypes'));
    }

    public function show($id)
    {
        $roomType = RoomType::where('status', 'active')
            ->with('rooms')
            ->findOrFail($id);

        return view('user.room-detail', compact('roomType'));
    }
}