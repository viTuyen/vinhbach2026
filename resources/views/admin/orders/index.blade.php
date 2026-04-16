@extends('layouts.admin')

@section('title', 'Đơn hàng')

@section('content')
    <h1 class="mb-6 font-serif text-2xl font-bold">Đơn hàng</h1>
    <div class="overflow-x-auto rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/30">
                <tr>
                    <th class="px-4 py-3 font-medium">Mã đơn</th>
                    <th class="px-4 py-3 font-medium">Khách</th>
                    <th class="px-4 py-3 font-medium">Tổng</th>
                    <th class="px-4 py-3 font-medium">Ngày</th>
                    <th class="px-4 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-b border-[var(--border)]/60">
                        <td class="px-4 py-3 font-medium">{{ $order->order_no }}</td>
                        <td class="px-4 py-3">{{ $order->customer_name }}</td>
                        <td class="px-4 py-3">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-[var(--primary)] hover:underline">Chi tiết</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
