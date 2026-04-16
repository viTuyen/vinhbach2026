@php
    $nav = [
        ['label' => 'Trang chủ', 'route' => route('home')],
        ['label' => 'Sản phẩm', 'route' => route('products.index')],
        ['label' => 'Về chúng tôi', 'route' => url('/#about')],
        ['label' => 'Ưu đãi', 'route' => route('promotions.index')],
        ['label' => 'Liên hệ', 'route' => route('contact')],
    ];
    $currentUrl = url()->current();
@endphp
<header class="fixed top-0 left-0 right-0 z-50 border-b border-[var(--border)] bg-[var(--background)]/95 backdrop-blur-sm">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/vinhbach-logo-round-transparent.png') }}" alt="Đặc sản Vinh Bách" class="h-12 w-12 shrink-0 object-contain md:h-14 md:w-14" loading="eager">
            <span class="font-serif text-2xl font-bold" style="color: oklch(0.36 0.15 146.41);">Đặc sản Vinh Bách</span>
        </a>
        <div class="hidden gap-8 lg:flex">
            @foreach ($nav as $item)
                @php $active = rtrim($currentUrl, '/') === rtrim($item['route'], '/'); @endphp
                <a href="{{ $item['route'] }}" class="text-sm font-medium transition-colors {{ $active ? 'text-[var(--primary)]' : 'text-[var(--foreground)]/80 hover:text-[var(--primary)]' }}">{{ $item['label'] }}</a>
            @endforeach
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('cart.show') }}" class="relative inline-flex rounded-md p-2 text-[var(--foreground)] hover:bg-[var(--muted)]" aria-label="Giỏ hàng">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-[var(--accent)] px-1 text-xs font-medium text-[var(--accent-foreground)]">{{ $cartCount }}</span>
            </a>
            <button type="button" class="rounded-md p-2 lg:hidden" data-mobile-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
        </div>
    </nav>
    <div id="mobile-nav" class="hidden border-t border-[var(--border)] bg-[var(--background)] lg:hidden">
        <div class="space-y-2 px-4 py-4">
            @foreach ($nav as $item)
                <a href="{{ $item['route'] }}" class="block py-2 text-base font-medium text-[var(--foreground)]/80 hover:text-[var(--primary)]">{{ $item['label'] }}</a>
            @endforeach
        </div>
    </div>
</header>
<script>
document.querySelector('[data-mobile-nav-toggle]')?.addEventListener('click', function () {
    const panel = document.getElementById('mobile-nav');
    if (!panel) return;
    const open = panel.classList.toggle('hidden');
    this.setAttribute('aria-expanded', String(!open));
});
</script>
