@extends('layouts.shop')

@section('title', 'Ưu đãi · Đặc sản Vinh Bách')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Khuyến mãi</p>
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Ưu đãi đặc biệt</h1>
            <p class="mt-2 text-[var(--muted-foreground)]">Những ưu đãi hấp dẫn dành riêng cho bạn</p>
        </div>
    </section>

    <section class="bg-[var(--background)] py-12 md:py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            @if ($promotions->count() > 0)
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($promotions as $promo)
                        @php
                            $imgSrc = $promo->image
                                ? (str_starts_with($promo->image, 'http') ? $promo->image : asset(ltrim($promo->image, '/')))
                                : asset('placeholder.jpg');
                        @endphp
                        <div class="overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--card)] flex flex-col">
                            <div class="aspect-video overflow-hidden bg-[var(--muted)]">
                                <img src="{{ $imgSrc }}" alt="{{ $promo->name }}" class="h-full w-full object-cover"
                                    onerror="this.src='{{ asset('placeholder.jpg') }}'">
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <h2 class="font-serif text-lg font-semibold text-[var(--foreground)] mb-2">{{ $promo->name }}</h2>

                                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-[var(--primary)]/10 px-3 py-1 text-xs font-medium text-[var(--primary)] self-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ $promo->time_label }}
                                </div>

                                @if ($promo->conditions)
                                    <p class="flex-1 text-sm leading-relaxed text-[var(--muted-foreground)]">{{ $promo->conditions }}</p>
                                @endif

                                <div class="mt-4">
                                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-[var(--primary)] hover:underline">
                                        Mua sắm ngay →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-[var(--border)] p-16 text-center text-[var(--muted-foreground)]">
                    Hiện chưa có ưu đãi nào. Hãy theo dõi chúng tôi để cập nhật sớm nhất!
                </div>
            @endif
        </div>
    </section>
@endsection
