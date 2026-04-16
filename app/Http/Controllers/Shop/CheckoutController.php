<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\CartSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View
    {
        $lines = CartSession::lines();
        $total = CartSession::total();
        $count = CartSession::count();

        return view('shop.checkout', compact('lines', 'total', 'count'));
    }

    public function store(Request $request): RedirectResponse
    {
        $lines = CartSession::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Giỏ hàng trống.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:2000',
        ]);

        $items = $lines->map(function ($line) {
            $p = $line->product;

            return [
                'product_id' => $p->id,
                'name' => $p->name,
                'price' => (int) $p->price,
                'quantity' => $line->quantity,
                'line_total' => $line->line_total,
            ];
        })->values()->all();

        $total = CartSession::total();

        $orderNo = 'VB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));

        Order::query()->create([
            'order_no' => $orderNo,
            'cart_token' => null,
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'total_amount' => $total,
            'items' => $items,
        ]);

        CartSession::clear();

        return redirect()
            ->route('checkout.thank-you')
            ->with('order_no', $orderNo);
    }

    public function thankYou(Request $request): View|RedirectResponse
    {
        $orderNo = $request->session()->get('order_no');
        if (! is_string($orderNo) || $orderNo === '') {
            return redirect()->route('home');
        }

        return view('shop.checkout-thank-you', compact('orderNo'));
    }
}
