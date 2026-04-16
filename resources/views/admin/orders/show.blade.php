@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-[var(--primary)] hover:underline">← Danh sách đơn</a>
    </div>
    <h1 class="mb-2 font-serif text-2xl font-bold">Đơn {{ $order->order_no }}</h1>
    <p class="mb-6 text-sm text-[var(--muted-foreground)]">{{ $order->created_at->format('d/m/Y H:i') }}</p>

    <div class="mb-6 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
        <h2 class="mb-3 font-semibold">Khách hàng</h2>
        <p>{{ $order->customer_name }}</p>
        <p class="text-[var(--muted-foreground)]">{{ $order->phone }}</p>
        <p class="mt-2 whitespace-pre-wrap">{{ $order->address }}</p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/30">
                <tr>
                    <th class="px-4 py-3 font-medium">Sản phẩm</th>
                    <th class="px-4 py-3 font-medium">Đơn giá</th>
                    <th class="px-4 py-3 font-medium">SL</th>
                    <th class="px-4 py-3 font-medium">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items ?? [] as $item)
                    <tr class="border-b border-[var(--border)]/60">
                        <td class="px-4 py-3">{{ $item['name'] ?? '' }}</td>
                        <td class="px-4 py-3">{{ number_format((int) ($item['price'] ?? 0), 0, ',', '.') }} đ</td>
                        <td class="px-4 py-3">{{ $item['quantity'] ?? 0 }}</td>
                        <td class="px-4 py-3">{{ number_format((int) ($item['line_total'] ?? 0), 0, ',', '.') }} đ</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="mt-4 text-right text-lg font-bold">Tổng: {{ number_format($order->total_amount, 0, ',', '.') }} đ</p>
@endsection
