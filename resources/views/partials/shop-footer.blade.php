<footer class="bg-[var(--foreground)] text-[var(--primary-foreground)]">
    <div class="mx-auto max-w-7xl px-4 py-12 md:py-16 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-5 lg:gap-12">
            {{-- Brand & contact --}}
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="mb-4 flex items-center gap-3">
                    <img src="{{ asset('images/vinhbach-logo-round-transparent.png') }}" alt="Đặc sản Vinh Bách" class="h-12 w-12 shrink-0 object-contain" loading="lazy">
                    <span class="font-serif text-2xl font-bold" style="color: oklch(0.36 0.15 146.41);">Đặc sản Vinh Bách</span>
                </a>
                <p class="mb-6 max-w-sm leading-relaxed text-[var(--primary-foreground)]/70">
                    🍃 An toàn - Thân thiện - Uy tín. Ghé Vinh Bách ngay hôm nay để chọn sức khỏe cho cả gia đình!
                </p>
                <div class="space-y-3 text-[var(--primary-foreground)]/70">
                    <a href="tel:0932460278" class="flex items-center gap-3 transition-colors hover:text-[var(--primary-foreground)]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--primary)] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                        093 110 6090
                    </a>
                    <a href="mailto:dacsanvinhbach@gmail.com" class="flex items-center gap-3 transition-colors hover:text-[var(--primary-foreground)]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--primary)] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        dacsanvinhbach@gmail.com
                    </a>
                </div>
            </div>

            {{-- Sản phẩm (categories from DB) --}}
            <div>
                <h4 class="mb-4 font-semibold">Sản phẩm</h4>
                <ul class="space-y-3 text-[var(--primary-foreground)]/70">
                    <li>
                        <a href="{{ route('products.index') }}" class="hover:text-[var(--primary-foreground)]">Tất cả sản phẩm</a>
                    </li>
                    @foreach ($footerCategories as $cat)
                        <li>
                            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="hover:text-[var(--primary-foreground)]">{{ $cat->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Cửa hàng --}}
            <div>
                <h4 class="mb-4 font-semibold">Cửa hàng</h4>
                <ul class="space-y-3 text-[var(--primary-foreground)]/70">
                    <li><a href="{{ url('/#about') }}" class="hover:text-[var(--primary-foreground)]">Về chúng tôi</a></li>
                    <li><a href="{{ route('posts.index') }}" class="hover:text-[var(--primary-foreground)]">Bài viết</a></li>
                </ul>
            </div>

            {{-- Đại lý & Facebook --}}
            <div>
                <h4 class="mb-4 font-semibold">Đại lý</h4>
                <ul class="space-y-3 text-[var(--primary-foreground)]/70 mb-6">
                    <li><a href="{{ route('dealers.index') }}" class="hover:text-[var(--primary-foreground)]">Danh sách đại lý</a></li>
                </ul>
                <h4 class="mb-4 font-semibold">Theo dõi chúng tôi</h4>
                <a href="https://www.facebook.com/profile.php?id=61585805076233" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-lg border border-[var(--primary-foreground)]/20 px-4 py-2 text-sm transition-colors hover:bg-[var(--primary-foreground)]/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    Fanpage Facebook
                </a>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-[var(--primary-foreground)]/10 pt-8 md:flex-row">
            <p class="text-sm text-[var(--primary-foreground)]/60">&copy; {{ date('Y') }} Đặc sản Vinh Bách. All rights reserved.</p>
            <a href="{{ route('contact') }}" class="text-sm text-[var(--primary-foreground)]/60 hover:text-[var(--primary-foreground)]">Liên hệ</a>
        </div>
    </div>
</footer>
