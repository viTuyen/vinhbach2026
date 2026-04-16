@php
    $format = fn (int $n) => number_format($n, 0, ',', '.').' đ';
    $catName = $product->category?->name ?? '';
    $imgSrc = $product->getImageUrl() ?? asset('placeholder.svg');
@endphp
<div class="group overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--card)] transition-all duration-300 hover:shadow-lg">
    <a href="{{ route('products.show', $product->slug) }}" class="block">
        <div class="relative aspect-square overflow-hidden bg-[var(--muted)]">
            <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('placeholder.svg') }}';">
            <div class="absolute left-3 top-3 flex flex-col gap-2">
                @if ($product->is_hot)
                    <span class="rounded-md bg-red-500 px-2 py-0.5 text-xs font-medium text-white">HOT</span>
                @endif
                @if ($product->is_new)
                    <span class="rounded-md bg-[var(--primary)] px-2 py-0.5 text-xs font-medium text-[var(--primary-foreground)]">Mới</span>
                @endif
                @if ($product->discount)
                    <span class="rounded-md bg-[var(--accent)] px-2 py-0.5 text-xs font-medium text-[var(--accent-foreground)]">-{{ $product->discount }}%</span>
                @endif
            </div>
        </div>
    </a>
    <div class="p-4">
        <p class="mb-1 text-xs uppercase tracking-wider text-[var(--muted-foreground)]">{{ $catName }}</p>
        <a href="{{ route('products.show', $product->slug) }}">
            <h3 class="mb-2 line-clamp-2 font-medium leading-tight text-[var(--foreground)] hover:text-[var(--primary)]">{{ $product->name }}</h3>
        </a>
        <div class="mb-3 flex items-center gap-1">
            @for ($i = 1; $i <= 5; $i++)
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i <= (int) $product->rating ? 'text-[var(--accent)]' : 'text-[var(--muted-foreground)]/30' }}" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
            @endfor
            <span class="text-xs text-[var(--muted-foreground)]">({{ $product->reviews }})</span>
        </div>
        <div class="mb-3 flex flex-wrap items-center gap-2">
            @if ($product->contact_only)
                <span class="text-lg font-bold text-[var(--primary)]">Liên hệ</span>
            @else
                <span class="text-lg font-bold text-[var(--primary)]">{{ $format((int) $product->price) }}</span>
                @if ($product->original_price)
                    <span class="text-sm text-[var(--muted-foreground)] line-through">{{ $format((int) $product->original_price) }}</span>
                @endif
            @endif
        </div>
        @if (!$product->contact_only)
        <form action="{{ route('cart.add') }}" method="post">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90 opacity-0 group-hover:opacity-100 transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                Thêm vào giỏ
            </button>
        </form>
        @else
        <a href="{{ route('contact') }}" class="flex w-full items-center justify-center gap-2 rounded-md border border-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary)] hover:bg-[var(--primary)] hover:text-[var(--primary-foreground)] opacity-0 group-hover:opacity-100 transition-opacity">
            Liên hệ đặt hàng
        </a>
        @endif
    </div>
</div>
