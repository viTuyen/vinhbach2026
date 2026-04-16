@extends('layouts.shop')

@section('title', 'Liên hệ · Đặc sản Vinh Bách')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Kết nối với chúng tôi</p>
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Liên hệ</h1>
        </div>
    </section>

    <section class="bg-[var(--background)] py-12 md:py-20">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            {{-- Contact info top --}}
            <div class="mb-12 grid gap-6 md:grid-cols-3">
                <div class="rounded-xl border border-[var(--border)] bg-[var(--card)] p-6 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[var(--primary)]/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                    </div>
                    <h3 class="font-semibold text-[var(--foreground)] mb-1">Điện thoại</h3>
                    <a href="tel:0932460278" class="text-[var(--primary)] hover:underline">093 110 6090</a>
                </div>
                <div class="rounded-xl border border-[var(--border)] bg-[var(--card)] p-6 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[var(--primary)]/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    </div>
                    <h3 class="font-semibold text-[var(--foreground)] mb-1">Email</h3>
                    <a href="mailto:dacsanvinhbach@gmail.com" class="text-[var(--primary)] hover:underline break-all">dacsanvinhbach@gmail.com</a>
                </div>
                <div class="rounded-xl border border-[var(--border)] bg-[var(--card)] p-6 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[var(--primary)]/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <h3 class="font-semibold text-[var(--foreground)] mb-1">Fanpage Facebook</h3>
                    <a href="https://www.facebook.com/DacSanVinhBach" target="_blank" rel="noopener noreferrer"
                        class="text-[var(--primary)] hover:underline">Đặc sản Vinh Bách</a>
                </div>
            </div>

            {{-- Two stores --}}
            <div class="grid gap-8 md:grid-cols-2">
                {{-- Store 1: Bình Thuận --}}
                <div class="overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--card)]">
                    <div class="p-6">
                        <div class="mb-1 inline-flex items-center gap-2 rounded-full bg-[var(--primary)]/10 px-3 py-1 text-xs font-medium text-[var(--primary)]">
                            Cửa hàng 1
                        </div>
                        <h2 class="mt-3 font-serif text-xl font-bold text-[var(--foreground)]">Đặc sản Vinh Bách – Bình Thuận</h2>
                        <div class="mt-4 space-y-3 text-sm text-[var(--muted-foreground)]">
                            <div class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-[var(--primary)] mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span>QL1A, thôn An Bình, xã Sông Phan, huyện Hàm Tân, tỉnh Bình Thuận</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                <a href="tel:0932460278" class="hover:text-[var(--primary)]">093 110 6090</a>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                <a href="mailto:dacsanvinhbach@gmail.com" class="hover:text-[var(--primary)]">dacsanvinhbach@gmail.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-[var(--border)]">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.0!2d107.7636635!3d10.8401135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31743570f8feb049%3A0xb0122cc99251eebc!2zxJDhurdjIFPhuqNuIFZpbmggQsOhY2g!5e0!3m2!1svi!2svn!4v1"
                            width="100%" height="224" style="border:0;display:block" allowfullscreen
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            title="Bản đồ cửa hàng Vinh Bách – Bình Thuận">
                        </iframe>
                    </div>
                </div>

                {{-- Store 2: Đồng Nai --}}
                <div class="overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--card)]">
                    <div class="p-6">
                        <div class="mb-1 inline-flex items-center gap-2 rounded-full bg-[var(--primary)]/10 px-3 py-1 text-xs font-medium text-[var(--primary)]">
                            Cửa hàng 2
                        </div>
                        <h2 class="mt-3 font-serif text-xl font-bold text-[var(--foreground)]">Đặc sản Vinh Bách – Đồng Nai</h2>
                        <div class="mt-4 space-y-3 text-sm text-[var(--muted-foreground)]">
                            <div class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-[var(--primary)] mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span>E24, tổ 1, Khu Phố 2, Long Bình Tân, Biên Hòa, Đồng Nai</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                <a href="tel:0932460278" class="hover:text-[var(--primary)]">086 270 6090</a>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                <a href="mailto:dacsanvinhbach@gmail.com" class="hover:text-[var(--primary)]">dacsanvinhbach@gmail.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-[var(--border)]">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d981.0!2d106.8666306!3d10.8965228!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3174df003d0df413%3A0x9fb7d48c400a252d!2zxJDhurdjIFPhuqNuIFZpbmggQsOhY2ggQ04yIEJpw6puIEhvw6A!5e0!3m2!1svi!2svn!4v1"
                            width="100%" height="224" style="border:0;display:block" allowfullscreen
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            title="Bản đồ cửa hàng Vinh Bách – Đồng Nai">
                        </iframe>
                    </div>
                </div>
            </div>

            {{-- Facebook embed --}}
            <div class="mt-12 rounded-2xl border border-[var(--border)] bg-[var(--card)] p-6 md:p-8">
                <h2 class="font-serif text-xl font-bold text-[var(--foreground)] mb-4">Theo dõi Fanpage</h2>
                <p class="text-sm text-[var(--muted-foreground)] mb-6">Cập nhật sản phẩm mới, ưu đãi và tin tức từ Đặc sản Vinh Bách qua Fanpage Facebook của chúng tôi.</p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="https://www.facebook.com/DacSanVinhBach" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-3 rounded-xl bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Xem Fanpage Facebook
                    </a>
                </div>
                <div class="mt-6" id="fb-page-embed">
                    <iframe
                        src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FDacSanVinhBach&tabs=timeline&width=500&height=400&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true"
                        width="100%" height="400" style="border:none;overflow:hidden;max-width:500px"
                        scrolling="no" frameborder="0" allowfullscreen="true"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
