<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('user.cart', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        if ($product->status !== 'active') {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $quantity = (int) $request->input('quantity', 1);

        if ($quantity < 1) {
            return back()->with('error', 'Jumlah produk tidak valid.');
        }

        if ($product->stock !== null && $quantity > $product->stock) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart = session()->get('cart', []);

        $currentQuantity = $cart[$product->id]['quantity'] ?? 0;
        $newQuantity = $currentQuantity + $quantity;

        if ($product->stock !== null && $newQuantity > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $cart[$product->id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $newQuantity,
        ];

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back();
        }

        $product = Product::findOrFail($id);

        if ($product->stock !== null &&
            $request->quantity > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok.');
        }

        $cart[$id]['quantity'] = $request->quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}