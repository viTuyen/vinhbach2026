@extends('layouts.admin')

@section('title', 'Tổng quan')

@section('content')
    <h1 class="mb-6 font-serif text-2xl font-bold">Tổng quan</h1>
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
            <p class="text-sm text-[var(--muted-foreground)]">Sản phẩm</p>
            <p class="text-3xl font-bold text-[var(--primary)]">{{ $productCount }}</p>
        </div>
        <div class="rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
            <p class="text-sm text-[var(--muted-foreground)]">Đơn hàng</p>
            <p class="text-3xl font-bold text-[var(--primary)]">{{ $orderCount }}</p>
        </div>
    </div>
@endsection
