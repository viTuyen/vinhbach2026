<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Support\CartSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(): View
    {
        $lines = CartSession::lines();
        $total = CartSession::total();
        $count = CartSession::count();

        return view('shop.cart', compact('lines', 'total', 'count'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'sometimes|integer|min:1|max:99',
        ]);

        CartSession::add((int) $data['product_id'], (int) ($data['quantity'] ?? 1));

        return back()->with('success', 'Đã thêm vào giỏ hàng');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        CartSession::setQuantity((int) $data['product_id'], (int) $data['quantity']);

        return back();
    }

    public function remove(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        CartSession::remove((int) $data['product_id']);

        return back();
    }

    public function clear(): RedirectResponse
    {
        CartSession::clear();

        return back();
    }
}
