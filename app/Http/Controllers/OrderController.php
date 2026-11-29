<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with('orderItems', 'payments')
            ->latest()
            ->get();

        return view('user.orders', compact('orders'));
    }

    public function store()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $order = DB::transaction(function () use ($cart) {
            $total = 0;
            $items = [];

            foreach ($cart as $item) {
                $product = Product::where('status', 'active')
                    ->lockForUpdate()
                    ->findOrFail($item['id']);

                $quantity = (int) $item['quantity'];

                if ($product->stock !== null &&
                    $quantity > $product->stock) {
                    throw new \Exception(
                        'Stok produk ' . $product->name . ' tidak mencukupi.'
                    );
                }

                $subtotal = $product->price * $quantity;
                $total += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_code' => 'ORD-' . strtoupper(Str::random(10)),
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->orderItems()->create($item);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat. Kode pesanan: ' . $order->order_code);
    }
}