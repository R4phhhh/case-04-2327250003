<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use App\Models\BookingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Events\BookingCreated;
use App\Jobs\NotifyAdminsOfNewBooking;
use App\Jobs\RecordBookingActivity;

class BookingController extends Controller
{
    public function create(Request $request, RoomType $roomType)
    {
        if ($roomType->status !== 'active') {
            abort(404);
        }

        $checkIn = $request->query('check_in');
        $checkOut = $request->query('check_out');

        $availableRooms = Room::where('room_type_id', $roomType->id)
            ->where('status', 'available')
            ->get();

        if ($checkIn && $checkOut) {
            $bookedRoomIds = BookingDetail::whereHas('booking', function ($query) use ($checkIn, $checkOut) {
                $query->whereIn('status', ['pending', 'accepted', 'confirmed'])
                    ->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn);
            })->pluck('room_id');

            $availableRooms = Room::where('room_type_id', $roomType->id)
                ->where('status', 'available')
                ->whereNotIn('id', $bookedRoomIds)
                ->get();
        }

        return view('user.booking', compact(
            'roomType',
            'availableRooms',
            'checkIn',
            'checkOut'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $totalNights = (int) $checkIn->diffInDays($checkOut);

        if ($totalNights > 7) {
            return back()
                ->withErrors([
                    'check_out' => 'Tanggal check-out maksimal 7 malam setelah check-in.'
                ])
                ->withInput();
        }

        $booking = DB::transaction(function () use ($request, $checkIn, $checkOut, $totalNights) {

            $roomType = RoomType::where('id', $request->room_type_id)
                ->where('status', 'active')
                ->firstOrFail();

            $room = Room::where('id', $request->room_id)
                ->where('room_type_id', $roomType->id)
                ->where('status', 'available')
                ->lockForUpdate()
                ->firstOrFail();

            $isBooked = BookingDetail::where('room_id', $room->id)
                ->whereHas('booking', function ($query) use ($checkIn, $checkOut) {
                    $query->whereIn('status', ['pending', 'accepted', 'confirmed'])
                        ->where('check_in', '<', $checkOut)
                        ->where('check_out', '>', $checkIn);
                })
                ->exists();

            if ($isBooked) {
                return null;
            }

            $totalPrice = $roomType->price_per_night * $totalNights;

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'booking_code' => 'HTL-' . strtoupper(Str::random(8)),
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'total_nights' => $totalNights,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'room_id' => $room->id,
                'price_per_night' => $roomType->price_per_night,
                'total_nights' => $totalNights,
                'subtotal' => $totalPrice,
            ]);

            return $booking;
        });

        if (!$booking) {
            return back()->with('error', 'Maaf, kamar sudah dipesan untuk tanggal tersebut.');
        }

        // Dua pekerjaan independen dimasukkan ke queue
        NotifyAdminsOfNewBooking::dispatch($booking->id);
        RecordBookingActivity::dispatch($booking->id);

        // Kirim event WebSocket kepada admin
        event(new BookingCreated(
            $booking->id,
            $booking->booking_code
        ));

        return redirect()->route('bookings.index')
            ->with('success', 'Pemesanan kamar berhasil dibuat.');
    }

    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('bookingDetails.room.roomType', 'payments')
            ->latest()
            ->get();

        return view('user.bookings', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->load(
            'user',
            'bookingDetails.room.roomType',
            'payments'
        );

        return view('user.booking-detail', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pemesanan ini tidak dapat dibatalkan.');
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Pemesanan berhasil dibatalkan.');
    }
}