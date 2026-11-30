<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Events\BookingStatusUpdated;
use App\Events\PaymentStatusUpdated;

class AdminController extends Controller
{
    // DASHBOARD
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();

        $pendingUsers = User::where('role', 'user')
            ->where('status', 'pending')
            ->count();

        $totalRoomTypes = RoomType::count();
        $totalRooms = Room::count();

        $totalBookings = Booking::count();

        $pendingBookings = Booking::where('status', 'pending')
            ->count();

        $pendingPayments = Payment::where('status', 'pending')
            ->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'pendingUsers',
            'totalRoomTypes',
            'totalRooms',
            'totalBookings',
            'pendingBookings',
            'pendingPayments'
        ));
    }

    // VERIFIKASI PENDAFTARAN
    public function registrations()
    {
        $users = User::where('role', 'user')
            ->latest()
            ->get();

        return view('admin.registrations', compact('users'));
    }

    public function registrationUpdate(Request $request, User $user)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if ($user->role !== 'user') {
            abort(404);
        }

        $user->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with(
            'success',
            'Status pendaftaran berhasil diperbarui.'
        );
    }

    // MANAJEMEN TIPE KAMAR
    public function roomTypes()
    {
        $roomTypes = RoomType::withCount('rooms')
            ->latest()
            ->get();

        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function roomTypeCreate()
    {
        return view('admin.room-types.create');
    }

    public function roomTypeStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'bed_type' => 'required|string|max:255',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('room-types', 'public');
        }

        RoomType::create($data);

        return redirect()->route('admin.room-types')
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function roomTypeEdit(RoomType $roomType)
    {
        return view('admin.room-types.edit', compact('roomType'));
    }

    public function roomTypeUpdate(Request $request, RoomType $roomType)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'bed_type' => 'nullable|string|max:255',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($roomType->image) {
                Storage::disk('public')->delete($roomType->image);
            }

            $data['image'] = $request->file('image')
                ->store('room-types', 'public');
        }

        $roomType->update($data);

        return redirect()->route('admin.room-types')
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function roomTypeDelete(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return back()->with(
                'error',
                'Tipe kamar tidak dapat dihapus karena masih memiliki data kamar.'
            );
        }

        if ($roomType->image) {
            Storage::disk('public')->delete($roomType->image);
        }

        $roomType->delete();

        return back()->with('success', 'Tipe kamar berhasil dihapus.');
    }

    // MANAJEMEN NOMOR KAMAR
    public function rooms()
    {
        $rooms = Room::with('roomType')
            ->latest()
            ->get();

        $roomTypes = RoomType::where('status', 'active')
            ->get();

        return view('admin.rooms.index', compact(
            'rooms',
            'roomTypes'
        ));
    }

    public function roomStore(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:50|unique:rooms,room_number',
            'floor' => 'nullable|integer|min:1',
            'status' => 'required|in:available,maintenance,inactive',
        ]);

        Room::create([
            'room_type_id' => $request->room_type_id,
            'room_number' => $request->room_number,
            'floor' => $request->floor,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function roomUpdate(Request $request, Room $room)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:50|unique:rooms,room_number,' . $room->id,
            'floor' => 'nullable|integer|min:1',
            'status' => 'required|in:available,maintenance,inactive',
        ]);

        $room->update([
            'room_type_id' => $request->room_type_id,
            'room_number' => $request->room_number,
            'floor' => $request->floor,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function roomDelete(Room $room)
    {
        if ($room->bookingDetails()->exists()) {
            return back()->with(
                'error',
                'Kamar tidak dapat dihapus karena memiliki riwayat pemesanan.'
            );
        }

        $room->delete();

        return back()->with('success', 'Kamar berhasil dihapus.');
    }

    // VERIFIKASI PEMESANAN
    public function bookings()
    {
        $bookings = Booking::with(
            'user',
            'bookingDetails.room.roomType',
            'payments'
        )->latest()->get();

        return view('admin.bookings', compact('bookings'));
    }

    public function bookingUpdate(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if ($booking->status !== 'pending') {
            return back()->with(
                'error',
                'Pemesanan ini sudah diverifikasi.'
            );
        }

        $booking->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        $message = $request->status === 'accepted'
            ? 'Pemesanan '.$booking->booking_code.' telah diterima Admin.'
            : 'Pemesanan '.$booking->booking_code.' telah ditolak Admin.';

        event(new BookingStatusUpdated(
            $booking->id,
            $booking->user_id,
            $booking->status,
            $message
        ));

        return back()->with(
            'success',
            'Status pemesanan berhasil diperbarui.'
        );
    }

    // VERIFIKASI PEMBAYARAN
    public function payments()
    {
        $payments = Payment::with('booking.user')
            ->latest()
            ->get();

        return view('admin.payments', compact('payments'));
    }

    public function paymentUpdate(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if ($payment->status !== 'pending') {
            return back()->with(
                'error',
                'Pembayaran ini sudah diverifikasi.'
            );
        }

        $payment->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        $payment->loadMissing('booking');

        $message = $request->status === 'accepted'
            ? 'Pembayaran '.$payment->booking->booking_code.' berhasil diverifikasi.'
            : 'Pembayaran '.$payment->booking->booking_code.' ditolak Admin.';

        event(new PaymentStatusUpdated(
            $payment->id,
            $payment->booking->user_id,
            $payment->status,
            $message
        ));

        return back()->with(
            'success',
            'Status pembayaran berhasil diperbarui.'
        );
    }

    // MANAJEMEN PENGUMUMAN
    public function announcements()
    {
        $announcements = Announcement::latest()->get();

        return view(
            'admin.announcements.index',
            compact('announcements')
        );
    }

    public function announcementCreate()
    {
        return view('admin.announcements.create');
    }

    public function announcementStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_published' => 'required|boolean',
        ]);

        Announcement::create([
            'created_by' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'is_published' => $request->is_published,
            'published_at' => $request->is_published ? now() : null,
        ]);

        return redirect()->route('admin.announcements')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function announcementEdit(Announcement $announcement)
    {
        return view(
            'admin.announcements.edit',
            compact('announcement')
        );
    }

    public function announcementUpdate(
        Request $request,
        Announcement $announcement
    ) {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_published' => 'required|boolean',
        ]);

        $publishedAt = $announcement->published_at;

        if ($request->is_published && !$publishedAt) {
            $publishedAt = now();
        }

        if (!$request->is_published) {
            $publishedAt = null;
        }

        $announcement->update([
            'title' => $request->title,
            'content' => $request->content,
            'is_published' => $request->is_published,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.announcements')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function announcementDelete(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}