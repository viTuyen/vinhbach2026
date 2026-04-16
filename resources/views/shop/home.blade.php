@extends('layouts.shop')

@section('title', 'Đặc sản Vinh Bách · Đặc sản sạch')

@section('content')
    {{-- HERO / BANNER SLIDER --}}
    @if ($banners->count() > 0)
    <section class="relative h-[600px] overflow-hidden bg-[var(--muted)] md:h-[700px]" id="hero" data-slide-count="{{ $banners->count() }}">
        @foreach ($banners as $index => $banner)
            @php
                $imgSrc = $banner->getImageUrl() ?? asset('placeholder.jpg');
            @endphp
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100 z-[1]' : 'opacity-0 z-0' }}" data-slide="{{ $index }}">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $imgSrc }}')">
                    <div class="absolute inset-0 bg-[var(--foreground)]/40"></div>
                </div>
                <div class="relative z-[2] flex h-full max-w-7xl items-center px-4 lg:px-8 mx-auto">
                    <div class="max-w-xl text-[var(--primary-foreground)]">
                        @if ($banner->subtitle)
                            <p class="mb-2 text-sm font-medium uppercase tracking-wider md:text-base">{{ $banner->subtitle }}</p>
                        @endif
                        <h1 class="font-serif text-4xl font-bold text-balance md:text-6xl lg:text-7xl mb-4">{{ $banner->title }}</h1>
                        @if ($banner->description)
                            <p class="mb-8 text-base leading-relaxed text-[var(--primary-foreground)]/90 md:text-lg">{{ $banner->description }}</p>
                        @endif
                        @if ($banner->button_type !== 'none')
                            <a href="{{ $banner->getButtonUrl() }}" class="inline-flex rounded-lg bg-[var(--primary)] px-8 py-3 text-base font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">
                                {{ $banner->getButtonLabel() }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
        @if ($banners->count() > 1)
            <button type="button" class="hero-prev absolute left-4 top-1/2 z-[3] flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-[var(--background)]/20 text-[var(--primary-foreground)] backdrop-blur-sm hover:bg-[var(--background)]/40" aria-label="Trước">‹</button>
            <button type="button" class="hero-next absolute right-4 top-1/2 z-[3] flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-[var(--background)]/20 text-[var(--primary-foreground)] backdrop-blur-sm hover:bg-[var(--background)]/40" aria-label="Sau">›</button>
            <div class="absolute bottom-8 left-1/2 z-[3] flex -translate-x-1/2 gap-3">
                @foreach ($banners as $index => $_)
                    <button type="button" class="hero-dot h-3 rounded-full transition-all {{ $index === 0 ? 'w-8 bg-[var(--primary-foreground)]' : 'w-3 bg-[var(--primary-foreground)]/50' }}" data-go="{{ $index }}" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </section>
    @endif

    {{-- CATEGORIES --}}
    @if ($categories->count() > 0)
    <section class="bg-[var(--muted)]/50 py-16 md:py-24">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="mb-12 text-center">
                <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Danh mục sản phẩm</p>
                <h2 class="font-serif text-3xl font-bold text-balance text-[var(--foreground)] md:text-4xl lg:text-5xl mb-4">Khám phá theo loại</h2>
                <p class="mx-auto max-w-2xl leading-relaxed text-[var(--muted-foreground)]">Chọn danh mục yêu thích của bạn và khám phá những sản phẩm tươi ngon nhất</p>
            </div>
            <div class="relative" id="home-categories">
                <button type="button" class="cat-prev absolute left-0 top-1/2 z-10 hidden h-10 w-10 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-[var(--border)] bg-[var(--card)] text-xl text-[var(--foreground)] shadow-sm hover:bg-[var(--muted)]" aria-label="Danh mục trước">‹</button>
                <button type="button" class="cat-next absolute right-0 top-1/2 z-10 hidden h-10 w-10 translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-[var(--border)] bg-[var(--card)] text-xl text-[var(--foreground)] shadow-sm hover:bg-[var(--muted)]" aria-label="Danh mục tiếp">›</button>
                <div class="cat-track flex gap-4 overflow-x-auto pb-2 md:gap-6 [&::-webkit-scrollbar]:hidden" style="-ms-overflow-style: none; scrollbar-width: none;">
                    @foreach ($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group" style="display:block;width:200px;min-width:200px;height:200px;flex-shrink:0">
                            <div class="rounded-2xl border border-[var(--border)] bg-[var(--card)]" style="position:relative;width:200px;height:200px;overflow:hidden">
                                @php
                                    $ci = asset('placeholder.svg');
                                    if ($category->image) {
                                        $ci = str_starts_with($category->image, 'http') || str_starts_with($category->image, '/')
                                            ? $category->image
                                            : asset('storage/'.$category->image);
                                    }
                                @endphp
                                <img src="{{ $ci }}" alt="{{ $category->name }}" class="transition-transform duration-500 group-hover:scale-110" style="width:100%;height:100%;object-fit:cover;display:block" loading="lazy">
                                <div class="absolute bottom-0 left-0 right-0" style="height:25%;background:rgba(255,255,255,0.5);backdrop-filter:blur(3px)"></div>
                                <div class="absolute bottom-0 left-0 right-0 p-3">
                                    <h3 class="break-words text-sm font-medium leading-snug" style="color:oklch(0.36 0.15 146.41)">{{ $category->name }}</h3>
                                    <p class="mt-0.5 text-xs" style="color:oklch(0.36 0.15 146.41);opacity:0.8">{{ $category->product_count }} sản phẩm</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- FEATURED PRODUCTS --}}
    @if ($featuredProducts->count() > 0)
    <section id="products" class="bg-[var(--background)] py-16 md:py-24">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="mb-12 text-center">
                <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Sản phẩm nổi bật</p>
                <h2 class="font-serif text-3xl font-bold text-balance text-[var(--foreground)] md:text-4xl lg:text-5xl mb-4">Được yêu thích nhất</h2>
                <p class="mx-auto max-w-2xl leading-relaxed text-[var(--muted-foreground)]">Những sản phẩm chất lượng cao được khách hàng tin tưởng và đánh giá cao nhất</p>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-12 text-center">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 font-medium text-[var(--primary)] underline-offset-4 hover:underline">Xem tất cả sản phẩm →</a>
            </div>
        </div>
    </section>
    @endif

    {{-- ABOUT --}}
    <section id="about" class="bg-[var(--background)] py-16 md:py-24">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div>
                    <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Về chúng tôi</p>
                    <h2 class="font-serif text-3xl font-bold text-balance text-[var(--foreground)] md:text-4xl lg:text-5xl mb-6">Bạn có tin vào một hành trình từ vườn nhà vươn ra biển lớn?</h2>
                    <p class="mb-8 leading-relaxed text-[var(--muted-foreground)]">
                        Năm 2022, Đặc sản Vinh Bách bắt đầu từ đất nắng gió Bình Thuận với Thanh Long và Đu Đủ sạch không hóa chất kèm với những đôi Đũa Kè truyền thống chất lượng. Sau 3 năm vun vén, giờ đây chúng tôi đã có mặt tại Biên Hòa để trao tận tay bạn hàng trăm sản phẩm hữu cơ: từ rau củ quả, thịt cá tự chăn nuôi tại trang trại Vinh Bách 1 đến các sản phẩm đến từ các nhà cung cấp, nông trại hữu cơ uy tín.
                    </p>
                    <div class="mb-8 grid grid-cols-3 gap-6">
                        <div>
                            <p class="text-3xl font-bold text-[var(--primary)] md:text-4xl">2+</p>
                            <p class="text-sm text-[var(--muted-foreground)]">Cửa hàng</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-[var(--primary)] md:text-4xl">100%</p>
                            <p class="text-sm text-[var(--muted-foreground)]">Sản phẩm không hóa chất</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-[var(--primary)] md:text-4xl">100%</p>
                            <p class="text-sm text-[var(--muted-foreground)]">Cam kết</p>
                        </div>
                    </div>
                </div>
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach ([
                        ['title' => 'Sản phẩm không hóa chất', 'desc' => 'Sản phẩm được chứng nhận, không thuốc trừ sâu, không phân hóa học, không hóa chất độc hại.'],
                        ['title' => 'Nguồn gốc rõ ràng', 'desc' => 'Mỗi sản phẩm đều có thông tin nguồn gốc minh bạch từ vườn đến tay người dùng.'],
                        ['title' => 'Giao hàng nhanh', 'desc' => 'Giao hàng toàn quốc, đóng gói cẩn thận đảm bảo sản phẩm tươi ngon nhất.'],
                        ['title' => 'Cam kết chất lượng', 'desc' => 'Đổi trả 100% nếu sản phẩm không đạt chất lượng như cam kết với khách hàng.'],
                    ] as $f)
                        <div class="rounded-2xl border border-[var(--border)] bg-[var(--card)] p-6 transition-shadow hover:shadow-md">
                            <h3 class="mb-2 font-semibold text-[var(--foreground)]">{{ $f['title'] }}</h3>
                            <p class="text-sm leading-relaxed text-[var(--muted-foreground)]">{{ $f['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
(function () {
    const root = document.getElementById('hero');
    if (!root) return;
    const slides = root.querySelectorAll('.hero-slide');
    const dots = root.querySelectorAll('.hero-dot');
    let i = 0;
    const n = slides.length;
    if (n <= 1) return;
    function show(idx) {
        i = (idx + n) % n;
        slides.forEach((s, j) => {
            s.classList.toggle('opacity-100', j === i);
            s.classList.toggle('z-[1]', j === i);
            s.classList.toggle('opacity-0', j !== i);
            s.classList.toggle('z-0', j !== i);
        });
        dots.forEach((d, j) => {
            d.classList.toggle('w-8', j === i);
            d.classList.toggle('w-3', j !== i);
            d.classList.toggle('bg-[var(--primary-foreground)]', j === i);
            d.classList.toggle('bg-[var(--primary-foreground)]/50', j !== i);
        });
    }
    root.querySelector('.hero-prev')?.addEventListener('click', () => show(i - 1));
    root.querySelector('.hero-next')?.addEventListener('click', () => show(i + 1));
    dots.forEach((d) => d.addEventListener('click', () => show(Number(d.dataset.go))));
    setInterval(() => show(i + 1), 5000);
})();

(function () {
    const root = document.getElementById('home-categories');
    if (!root) return;
    const track = root.querySelector('.cat-track');
    const prev = root.querySelector('.cat-prev');
    const next = root.querySelector('.cat-next');
    if (!track || !prev || !next) return;
    const step = 220;

    function updateButtons() {
        const hasOverflow = track.scrollWidth > track.clientWidth + 2;
        prev.classList.toggle('hidden', !hasOverflow);
        next.classList.toggle('hidden', !hasOverflow);
        if (!hasOverflow) return;
        prev.disabled = track.scrollLeft <= 0;
        next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
        prev.classList.toggle('opacity-40', prev.disabled);
        next.classList.toggle('opacity-40', next.disabled);
    }

    prev.addEventListener('click', () => track.scrollBy({ left: -step, behavior: 'smooth' }));
    next.addEventListener('click', () => track.scrollBy({ left: step, behavior: 'smooth' }));
    track.addEventListener('scroll', updateButtons, { passive: true });
    window.addEventListener('resize', updateButtons);
    updateButtons();
})();
</script>
@endpush
