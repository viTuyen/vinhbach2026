@extends('layouts.shop')

@section('title', 'Sản phẩm · FreshGreen')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Danh sách sản phẩm</p>
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Tất cả sản phẩm</h1>
        </div>
    </section>

    <section class="bg-[var(--background)] py-10">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            @php
                $cat = request('category');
                $search = request('search');
                $sort = request('sort', 'newest');
            @endphp
            <div class="mb-8 flex flex-wrap gap-2">
                <a href="{{ route('products.index', array_filter(['search' => $search, 'sort' => $sort])) }}" class="rounded-full border border-[var(--border)] px-4 py-2 text-sm transition-colors {{ ! $cat ? 'bg-[var(--primary)] text-[var(--primary-foreground)] border-[var(--primary)]' : 'bg-[var(--background)] hover:border-[var(--primary)]' }}">Tất cả</a>
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', array_filter(['category' => $category->slug, 'search' => $search, 'sort' => $sort])) }}" class="rounded-full border border-[var(--border)] px-4 py-2 text-sm transition-colors {{ $cat === $category->slug ? 'bg-[var(--primary)] text-[var(--primary-foreground)] border-[var(--primary)]' : 'bg-[var(--background)] hover:border-[var(--primary)]' }}">{{ $category->name }}</a>
                @endforeach
            </div>

            <form class="mb-8 grid grid-cols-1 gap-3 md:grid-cols-4" method="get" action="{{ route('products.index') }}">
                @if ($cat)
                    <input type="hidden" name="category" value="{{ $cat }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm theo tên sản phẩm..." class="md:col-span-2 h-10 rounded-md border border-[var(--border)] bg-[var(--background)] px-3 text-sm outline-none focus:border-[var(--primary)]">
                <select name="sort" class="h-10 rounded-md border border-[var(--border)] bg-[var(--background)] px-3 text-sm outline-none focus:border-[var(--primary)]">
                    <option value="newest" @selected($sort === 'newest')>Mới nhất</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Giá tăng dần</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Giá giảm dần</option>
                    <option value="rating_desc" @selected($sort === 'rating_desc')>Đánh giá cao</option>
                </select>
                <button type="submit" class="h-10 rounded-md bg-[var(--primary)] px-4 text-sm font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">Áp dụng</button>
            </form>

            @if ($products->count() > 0)
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-10">{{ $products->links() }}</div>
            @else
                <div class="rounded-xl border border-[var(--border)] p-10 text-center text-[var(--muted-foreground)]">
                    Không có sản phẩm phù hợp với bộ lọc hiện tại.
                </div>
            @endif
        </div>
    </section>
@endsection
