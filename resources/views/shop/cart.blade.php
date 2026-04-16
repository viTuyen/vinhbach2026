@extends('layouts.shop')

@section('title', 'Giỏ hàng · FreshGreen')

@section('content')
    @php
        $format = fn (int $n) => number_format($n, 0, ',', '.').' đ';
    @endphp
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Giỏ hàng</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 lg:px-8 grid gap-8 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                @forelse ($lines as $line)
                    @php $p = $line->product; @endphp
                    <div class="flex flex-col gap-4 rounded-xl border border-[var(--border)] p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex gap-4">
                            @php
                                $raw = $p->image ?? '/placeholder.svg';
                                $src = str_starts_with((string) $raw, 'http') ? $raw : asset(ltrim((string) $raw, '/'));
                            @endphp
                            <img src="{{ $src }}" alt="" class="h-20 w-20 shrink-0 rounded-lg object-cover" loading="lazy">
                            <div>
                                <p class="font-medium text-[var(--foreground)]">{{ $p->name }}</p>
                                <p class="text-sm text-[var(--muted-foreground)]">{{ $format((int) $p->price) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-4 sm:justify-end">
                            <form action="{{ route('cart.update') }}" method="post" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                <button type="submit" name="quantity" value="{{ max(1, $line->quantity - 1) }}" class="h-8 w-8 rounded border border-[var(--border)]" aria-label="Giảm">−</button>
                                <span class="w-8 text-center">{{ $line->quantity }}</span>
                                <button type="submit" name="quantity" value="{{ min(99, $line->quantity + 1) }}" class="h-8 w-8 rounded border border-[var(--border)]" aria-label="Tăng">+</button>
                            </form>
                            <div class="text-right">
                                <p class="font-semibold">{{ $format($line->line_total) }}</p>
                                <form action="{{ route('cart.remove') }}" method="post" class="inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <button type="submit" class="text-sm text-red-600 hover:underline">Xóa</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-[var(--border)] p-8 text-center text-[var(--muted-foreground)]">
                        Giỏ hàng đang trống.
                    </div>
                @endforelse
            </div>

            <div class="h-fit rounded-xl border border-[var(--border)] p-5">
                <h2 class="mb-4 font-semibold text-[var(--foreground)]">Tóm tắt đơn hàng</h2>
                <div class="mb-2 flex justify-between text-sm">
                    <span>Tổng sản phẩm</span>
                    <span>{{ $count }}</span>
                </div>
                <div class="mb-4 flex justify-between">
                    <span>Tạm tính</span>
                    <span class="font-semibold">{{ $format($total) }}</span>
                </div>
                <a href="{{ route('checkout.show') }}" class="mb-2 block rounded-md bg-[var(--primary)] py-2.5 text-center font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">Tiến hành thanh toán</a>
                @if ($count > 0)
                    <form action="{{ route('cart.clear') }}" method="post">
                        @csrf
                        <button type="submit" class="w-full text-sm text-[var(--muted-foreground)] underline">Xóa toàn bộ giỏ</button>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection
