@extends('layouts.shop')

@section('title', 'Thanh toán · FreshGreen')

@section('content')
    @php
        $format = fn (int $n) => number_format($n, 0, ',', '.').' đ';
    @endphp
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Thanh toán</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="mx-auto max-w-4xl px-4 lg:px-8">
            @if ($count === 0)
                <div class="rounded-xl border border-[var(--border)] p-8 text-center text-[var(--muted-foreground)]">
                    Giỏ hàng trống. <a href="{{ route('products.index') }}" class="text-[var(--primary)] underline">Chọn sản phẩm</a>
                </div>
            @else
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="rounded-xl border border-[var(--border)] p-5">
                        <h2 class="mb-4 font-semibold text-[var(--foreground)]">Sản phẩm trong đơn</h2>
                        <div class="space-y-3">
                            @foreach ($lines as $line)
                                @php
                                    $p = $line->product;
                                    $src = $p->getImageUrl() ?? asset('placeholder.jpg');
                                @endphp
                                <div class="flex items-center gap-3 rounded-lg border border-[var(--border)] p-3">
                                    <img src="{{ $src }}" alt="{{ $p->name }}" class="h-16 w-16 rounded-md object-cover" onerror="this.src='{{ asset('placeholder.jpg') }}'">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-medium text-[var(--foreground)]">{{ $p->name }}</p>
                                        <p class="text-sm text-[var(--muted-foreground)]">SL: {{ $line->quantity }}</p>
                                    </div>
                                    <p class="text-sm font-semibold text-[var(--foreground)]">{{ $format($line->line_total) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <form method="post" action="{{ route('checkout.store') }}" class="grid gap-4 rounded-xl border border-[var(--border)] p-6">
                        @csrf
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Họ tên" class="h-10 rounded-md border border-[var(--border)] px-3 text-sm outline-none focus:border-[var(--primary)]">
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Số điện thoại" class="h-10 rounded-md border border-[var(--border)] px-3 text-sm outline-none focus:border-[var(--primary)]">
                        <textarea name="address" rows="4" required placeholder="Địa chỉ nhận hàng" class="rounded-md border border-[var(--border)] px-3 py-2 text-sm outline-none focus:border-[var(--primary)]">{{ old('address') }}</textarea>
                        @if ($errors->any())
                            <ul class="list-inside list-disc text-sm text-red-600">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <div class="text-sm text-[var(--muted-foreground)]">
                            Tổng thanh toán: <span class="font-semibold text-[var(--foreground)]">{{ $format($total) }}</span>
                        </div>
                        <button type="submit" class="h-10 rounded-md bg-[var(--primary)] font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">Đặt hàng</button>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
