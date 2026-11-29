<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // DASHBOARD
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $pendingUsers = User::where('role', 'user')
            ->where('status', 'pending')->count();

        $totalProducts = Product::count();
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $pendingPayments = Payment::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'pendingUsers',
            'totalProducts',
            'totalOrders',
            'pendingOrders',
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

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    // MANAJEMEN PRODUK
    public function products()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function productCreate()
    {
        return view('admin.products.create');
    }

    public function productStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function productEdit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function productUpdate(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function productDelete(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // VERIFIKASI PESANAN
    public function orders()
    {
        $orders = Order::with('user', 'orderItems', 'payments')
            ->latest()
            ->get();

        return view('admin.orders', compact('orders'));
    }

    public function orderUpdate(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan ini sudah diverifikasi.');
        }

        $order->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // VERIFIKASI PEMBAYARAN
    public function payments()
    {
        $payments = Payment::with('order.user')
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
            return back()->with('error', 'Pembayaran ini sudah diverifikasi.');
        }

        $payment->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    // MANAJEMEN PENGUMUMAN
    public function announcements()
    {
        $announcements = Announcement::latest()->get();

        return view('admin.announcements.index', compact('announcements'));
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
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function announcementUpdate(Request $request, Announcement $announcement)
    {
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