@extends('layouts.shop')

@section('title', 'Đại lý · Đặc sản Vinh Bách')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Hệ thống phân phối</p>
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Đại lý Đặc sản Vinh Bách</h1>
            <p class="mt-2 text-[var(--muted-foreground)]">Tìm đại lý gần nhất để mua sản phẩm Đặc sản Vinh Bách</p>
        </div>
    </section>

    <section class="bg-[var(--background)] py-12 md:py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            @php
                $regionOrder = ['north' => 'Miền Bắc', 'central' => 'Miền Trung', 'south' => 'Miền Nam'];
            @endphp

            @forelse ($dealers as $region => $group)
                <div class="mb-10">
                    <h2 class="font-serif text-2xl font-bold text-[var(--foreground)] mb-6 pb-3 border-b border-[var(--border)]">
                        {{ $regionOrder[$region] ?? $region }}
                    </h2>
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($group as $dealer)
                            <div class="rounded-xl border border-[var(--border)] bg-[var(--card)] p-5 hover:shadow-md transition-shadow">
                                <h3 class="font-semibold text-[var(--foreground)] mb-1">{{ $dealer->name }}</h3>
                                <p class="text-sm text-[var(--muted-foreground)] mb-3 leading-relaxed">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block shrink-0 mr-1 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    {{ $dealer->address }}
                                </p>
                                <a href="tel:{{ preg_replace('/[^0-9]/', '', $dealer->phone) }}"
                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[var(--primary)] hover:underline mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    {{ $dealer->phone }}
                                </a>
                                @if ($dealer->products_supplied)
                                    <p class="mt-2 text-xs text-[var(--muted-foreground)]">
                                        <span class="font-medium text-[var(--foreground)]">Sản phẩm:</span> {{ $dealer->products_supplied }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-[var(--border)] p-16 text-center text-[var(--muted-foreground)]">
                    Chưa có thông tin đại lý. Vui lòng liên hệ trực tiếp với chúng tôi.
                </div>
            @endforelse
        </div>
    </section>
@endsection
