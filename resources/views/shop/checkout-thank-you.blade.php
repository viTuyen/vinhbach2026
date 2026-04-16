@extends('layouts.shop')

@section('title', 'Đặt hàng thành công · FreshGreen')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Cảm ơn bạn</h1>
        </div>
    </section>

    <section class="py-10">
        <div class="mx-auto max-w-2xl px-4 text-center lg:px-8">
            <div class="rounded-xl border border-[var(--border)] p-8">
                <h2 class="mb-2 text-xl font-semibold text-[var(--foreground)]">Đặt hàng thành công</h2>
                <p class="text-[var(--muted-foreground)]">Mã đơn của bạn: <span class="font-medium text-[var(--foreground)]">{{ $orderNo }}</span></p>
                <a href="{{ route('products.index') }}" class="mt-6 inline-block text-[var(--primary)] underline underline-offset-4">Tiếp tục mua hàng</a>
            </div>
        </div>
    </section>
@endsection
