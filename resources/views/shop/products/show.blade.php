@extends('layouts.shop')

@section('title', $product->name . ' · Đặc sản Vinh Bách')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-6">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <nav class="flex items-center gap-2 text-sm text-[var(--muted-foreground)]">
                <a href="{{ route('home') }}" class="hover:text-[var(--primary)]">Trang chủ</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="hover:text-[var(--primary)]">Sản phẩm</a>
                @if ($product->category)
                    <span>/</span>
                    <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-[var(--primary)]">{{ $product->category->name }}</a>
                @endif
                <span>/</span>
                <span class="text-[var(--foreground)]">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <section class="bg-[var(--background)] py-10 md:py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
                {{-- Images --}}
                <div>
                    @php
                        $allImages = $product->getImageUrls();
                        if (empty($allImages)) $allImages = [asset('placeholder.jpg')];
                    @endphp
                    <div class="relative aspect-square overflow-hidden rounded-2xl bg-[var(--muted)]" id="main-img-wrapper">
                        <img id="main-img" src="{{ $allImages[0] }}" alt="{{ $product->name }}" class="h-full w-full object-cover" onerror="this.src='{{ asset('placeholder.jpg') }}'">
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
                    @if (count($allImages) > 1)
                        <div class="mt-3 flex gap-3 overflow-x-auto pb-1">
                            @foreach ($allImages as $idx => $img)
                                <button type="button" onclick="document.getElementById('main-img').src='{{ $img }}'"
                                    class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border-2 border-[var(--border)] hover:border-[var(--primary)] transition-colors">
                                    <img src="{{ $img }}" alt="Ảnh {{ $idx + 1 }}" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div>
                    @if ($product->category)
                        <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">{{ $product->category->name }}</p>
                    @endif
                    <h1 class="font-serif text-2xl font-bold text-[var(--foreground)] md:text-3xl lg:text-4xl mb-4">{{ $product->name }}</h1>

                    {{-- Rating --}}
                    <div class="mb-4 flex items-center gap-2">
                        <div class="flex items-center gap-0.5">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $i <= (int) $product->rating ? 'text-[var(--accent)]' : 'text-[var(--muted-foreground)]/30' }}" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            @endfor
                        </div>
                        <span class="text-sm text-[var(--muted-foreground)]">{{ $product->reviews }} đánh giá</span>
                    </div>

                    {{-- Price --}}
                    <div class="mb-6 flex flex-wrap items-end gap-3">
                        @if ($product->contact_only)
                            <span class="text-3xl font-bold text-[var(--primary)]">Liên hệ</span>
                        @else
                            <span class="text-3xl font-bold text-[var(--primary)]">{{ number_format((int) $product->price, 0, ',', '.') }} đ</span>
                            @if ($product->original_price)
                                <span class="text-lg text-[var(--muted-foreground)] line-through">{{ number_format((int) $product->original_price, 0, ',', '.') }} đ</span>
                            @endif
                            @if ($product->discount)
                                <span class="rounded-md bg-red-100 px-2 py-0.5 text-sm font-semibold text-red-600">Tiết kiệm {{ $product->discount }}%</span>
                            @endif
                        @endif
                    </div>

                    {{-- Stock --}}
                    @if ($product->stock !== null)
                        <p class="mb-4 text-sm {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock > 0 ? "Còn {$product->stock} sản phẩm" : 'Tạm hết hàng' }}
                        </p>
                    @endif

                    {{-- Actions --}}
                    @if ($product->contact_only)
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('contact') }}" class="flex-1 rounded-lg bg-[var(--primary)] px-6 py-3 text-center font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">
                                Liên hệ đặt hàng
                            </a>
                            <a href="tel:0932460278" class="flex-1 rounded-lg border border-[var(--border)] px-6 py-3 text-center font-medium hover:bg-[var(--muted)]">
                                Gọi: 086 270 6090
                            </a>
                        </div>
                    @else
                        <form action="{{ route('cart.add') }}" method="post" class="flex flex-wrap gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="flex items-center gap-2">
                                <label class="text-sm font-medium">Số lượng:</label>
                                <input type="number" name="quantity" value="1" min="1" @if($product->stock !== null) max="{{ $product->stock }}" @endif
                                    class="h-10 w-20 rounded-md border border-[var(--border)] px-3 text-sm text-center">
                            </div>
                            <button type="submit" class="flex-1 rounded-lg border border-[var(--primary)] px-6 py-2.5 text-center font-medium text-[var(--primary)] hover:bg-[var(--primary)] hover:text-[var(--primary-foreground)]">
                                Thêm vào giỏ
                            </button>
                            <button type="submit" formaction="{{ route('cart.add') }}" name="buy_now" value="1"
                                class="flex-1 rounded-lg bg-[var(--primary)] px-6 py-2.5 text-center font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">
                                Mua ngay
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Detail tabs --}}
            @if ($product->description || $product->ingredients || $product->usage)
                <div class="mt-12 md:mt-16">
                    <div class="border-b border-[var(--border)] mb-6 flex gap-6" id="tabs">
                        @if ($product->description)
                            <button type="button" class="tab-btn -mb-px border-b-2 border-[var(--primary)] pb-3 text-sm font-medium text-[var(--primary)]" data-tab="desc">Mô tả sản phẩm</button>
                        @endif
                        @if ($product->ingredients)
                            <button type="button" class="tab-btn -mb-px border-b-2 border-transparent pb-3 text-sm font-medium text-[var(--muted-foreground)] hover:text-[var(--foreground)]" data-tab="ingredients">Thành phần</button>
                        @endif
                        @if ($product->usage)
                            <button type="button" class="tab-btn -mb-px border-b-2 border-transparent pb-3 text-sm font-medium text-[var(--muted-foreground)] hover:text-[var(--foreground)]" data-tab="usage">Cách dùng</button>
                        @endif
                    </div>

                    @if ($product->description)
                        <div class="tab-content hidden" id="tab-desc">
                            <div class="product-content rounded-xl border border-[var(--border)] bg-white p-6 md:p-8">
                                {!! $product->description !!}
                            </div>
                        </div>
                    @endif
                    @if ($product->ingredients)
                        <div class="tab-content hidden" id="tab-ingredients">
                            <div class="product-content rounded-xl border border-[var(--border)] bg-white p-6 md:p-8">
                                {!! nl2br(e($product->ingredients)) !!}
                            </div>
                        </div>
                    @endif
                    @if ($product->usage)
                        <div class="tab-content hidden" id="tab-usage">
                            <div class="product-content rounded-xl border border-[var(--border)] bg-white p-6 md:p-8">
                                {!! nl2br(e($product->usage)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Related products --}}
            @if ($related->count() > 0)
                <div class="mt-12 md:mt-20">
                    <h2 class="font-serif text-2xl font-bold text-[var(--foreground)] mb-8">Sản phẩm liên quan</h2>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($related as $p)
                            @include('partials.product-card', ['product' => $p])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<style>
.product-content {
    font-size: 0.9375rem;
    line-height: 1.75;
    color: var(--foreground);
    overflow-x: auto;
    word-break: break-word;
    overflow-wrap: break-word;
}
.product-content p,
.product-content li,
.product-content td {
    text-align: justify;
    hyphens: auto;
}
.product-content img {
    max-width: 100%;
    height: auto;
    display: block;
    border-radius: 0.5rem;
    margin: 1rem auto;
}
.product-content table {
    width: 100%;
    border-collapse: collapse;
    overflow-x: auto;
    display: block;
}
.product-content table td,
.product-content table th {
    border: 1px solid var(--border);
    padding: 0.5rem 0.75rem;
    text-align: left;
}
.product-content h1, .product-content h2, .product-content h3,
.product-content h4, .product-content h5, .product-content h6 {
    font-weight: 600;
    margin: 1.25rem 0 0.5rem;
    line-height: 1.35;
}
.product-content h2 { font-size: 1.25rem; }
.product-content h3 { font-size: 1.1rem; }
.product-content ul, .product-content ol {
    padding-left: 1.5rem;
    margin: 0.75rem 0;
}
.product-content ul { list-style-type: disc; }
.product-content ol { list-style-type: decimal; }
.product-content a { color: var(--primary); text-decoration: underline; }
/* strip highlight backgrounds from editor */
.product-content * { background-color: transparent !important; }
</style>
<script>
(function () {
    const btns = document.querySelectorAll('.tab-btn');
    const panels = document.querySelectorAll('.tab-content');
    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => {
                b.classList.remove('border-[var(--primary)]', 'text-[var(--primary)]');
                b.classList.add('border-transparent', 'text-[var(--muted-foreground)]');
            });
            btn.classList.add('border-[var(--primary)]', 'text-[var(--primary)]');
            btn.classList.remove('border-transparent', 'text-[var(--muted-foreground)]');
            panels.forEach(p => p.classList.add('hidden'));
            const target = document.getElementById('tab-' + btn.dataset.tab);
            if (target) target.classList.remove('hidden');
        });
    });
    // Activate first tab
    if (btns.length > 0) btns[0].click();
})();
</script>
@endpush
