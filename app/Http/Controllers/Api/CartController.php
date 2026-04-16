<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $cart = $this->resolveCart($request);

        if (! $cart) {
            return response()->json([
                'data' => [
                    'items' => [],
                    'total' => 0,
                    'count' => 0,
                    'token' => null,
                ],
            ]);
        }

        return response()->json(['data' => $this->serializeCart($cart)]);
    }

    public function addItem(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $token = $this->resolveToken($request) ?? Str::uuid()->toString();
        $quantity = (int) ($payload['quantity'] ?? 1);
        $productId = (int) $payload['product_id'];

        $cart = Cart::query()->firstOrCreate(['token' => $token], ['token' => $token]);
        $item = $cart->items()->firstOrCreate(
            ['product_id' => $productId],
            ['quantity' => 0]
        );
        $item->quantity = min(99, $item->quantity + $quantity);
        $item->save();

        $cart->load('items.product');
        return response()->json(['data' => $this->serializeCart($cart)]);
    }

    public function updateItem(Request $request, Product $product): JsonResponse
    {
        $payload = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = $this->resolveCart($request);
        if (! $cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $item = $cart->items()->where('product_id', $product->id)->first();
        if (! $item) {
            return response()->json(['message' => 'Cart item not found'], 404);
        }

        $item->quantity = (int) $payload['quantity'];
        $item->save();

        $cart->load('items.product');
        return response()->json(['data' => $this->serializeCart($cart)]);
    }

    public function removeItem(Request $request, Product $product): JsonResponse
    {
        $cart = $this->resolveCart($request);
        if (! $cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $cart->items()->where('product_id', $product->id)->delete();
        $cart->load('items.product');

        return response()->json(['data' => $this->serializeCart($cart)]);
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->resolveCart($request);
        if ($cart) {
            $cart->items()->delete();
            $cart->load('items.product');
        }

        return response()->json([
            'data' => $cart ? $this->serializeCart($cart) : [
                'items' => [],
                'total' => 0,
                'count' => 0,
                'token' => $this->resolveToken($request),
            ],
        ]);
    }

    public function checkout(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $cart = $this->resolveCart($request);
        if (! $cart || $cart->items()->count() === 0) {
            return response()->json(['message' => 'Cart is empty'], 422);
        }

        $cart->load('items.product');
        $snapshot = $this->serializeCart($cart);

        $order = DB::transaction(function () use ($payload, $cart, $snapshot): Order {
            $order = Order::query()->create([
                'order_no' => 'FG-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4)),
                'cart_token' => $cart->token,
                'customer_name' => $payload['customer_name'],
                'phone' => $payload['phone'],
                'address' => $payload['address'],
                'total_amount' => $snapshot['total'],
                'items' => $snapshot['items'],
            ]);

            $cart->checked_out_at = now();
            $cart->save();
            $cart->items()->delete();

            return $order;
        });

        return response()->json([
            'data' => [
                'orderNo' => $order->order_no,
                'totalAmount' => $order->total_amount,
            ],
        ]);
    }

    private function resolveToken(Request $request): ?string
    {
        $token = $request->header('X-Cart-Token', $request->query('token'));
        return is_string($token) && $token !== '' ? $token : null;
    }

    private function resolveCart(Request $request): ?Cart
    {
        $token = $this->resolveToken($request);
        if (! $token) {
            return null;
        }

        return Cart::query()
            ->where('token', $token)
            ->whereNull('checked_out_at')
            ->with('items.product')
            ->first();
    }

    private function serializeCart(Cart $cart): array
    {
        $items = $cart->items
            ->filter(fn ($item) => $item->product !== null)
            ->map(function ($item): array {
                $lineTotal = $item->product->price * $item->quantity;
                return [
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'image' => $item->product->image,
                    'quantity' => $item->quantity,
                    'lineTotal' => $lineTotal,
                ];
            })
            ->values();

        return [
            'token' => $cart->token,
            'items' => $items,
            'count' => $items->sum('quantity'),
            'total' => $items->sum('lineTotal'),
        ];
    }
}
