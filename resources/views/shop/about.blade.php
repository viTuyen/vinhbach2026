@extends('layouts.shop')

@section('title', 'Về chúng tôi · Đặc sản Vinh Bách')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Câu chuyện của chúng tôi</p>
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Về Đặc sản Vinh Bách</h1>
        </div>
    </section>

    <section class="bg-[var(--background)] py-12 md:py-20">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            {{-- Hero about --}}
            <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16 mb-16 md:mb-24">
                <div>
                    <h2 class="font-serif text-3xl font-bold text-balance text-[var(--foreground)] md:text-4xl mb-6">
                        Bạn có tin vào một hành trình từ vườn nhà vươn ra biển lớn?
                    </h2>
                    <p class="mb-6 leading-relaxed text-[var(--muted-foreground)]">
                        Năm 2022, Đặc sản Vinh Bách bắt đầu từ đất nắng gió Bình Thuận với Thanh Long và Đu Đủ sạch 100%. Sau 3 năm vun vén, giờ đây chúng tôi đã có mặt tại Biên Hòa để trao tận tay bạn hàng trăm sản phẩm hữu cơ: từ nước mắm truyền thống Lagi, mật hoa dừa Sokfarm đến rau củ quả, thịt cá tự chăn nuôi tại trang trại Vinh Bách 1.
                    </p>
                    <p class="mb-8 leading-relaxed text-[var(--muted-foreground)]">
                        Với hơn nhiều năm hoạt động trong lĩnh vực nông sản sạch, chúng tôi tự hào là đơn vị tiên phong trong việc xây dựng chuỗi cung ứng minh bạch từ vườn đến tay người tiêu dùng.
                    </p>
                    <div class="grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-[var(--primary)] md:text-4xl">2+</p>
                            <p class="text-sm text-[var(--muted-foreground)]">Cửa hàng</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-[var(--primary)] md:text-4xl">100%</p>
                            <p class="text-sm text-[var(--muted-foreground)]">Sản phẩm không hóa chất</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-[var(--primary)] md:text-4xl">98%</p>
                            <p class="text-sm text-[var(--muted-foreground)]">Hài lòng</p>
                        </div>
                    </div>
                </div>
                <div class="aspect-video overflow-hidden rounded-2xl bg-[var(--muted)]">
                    <img src="{{ asset('placeholder.jpg') }}" alt="Đặc sản Vinh Bách farm" class="h-full w-full object-cover">
                </div>
            </div>

            {{-- Values --}}
            <div class="mb-16 md:mb-24">
                <div class="mb-12 text-center">
                    <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Cam kết của chúng tôi</p>
                    <h2 class="font-serif text-2xl font-bold text-[var(--foreground)] md:text-3xl">Giá trị cốt lõi</h2>
                </div>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['title' => 'Không hóa chất', 'desc' => 'Sản phẩm được kiểm định chất lượng, không thuốc trừ sâu, không hóa chất độc hại.'],
                        ['title' => 'Nguồn gốc rõ ràng', 'desc' => 'Mỗi sản phẩm đều có thông tin nguồn gốc rõ ràng từ vườn đến tay người dùng.'],
                        ['title' => 'Giao hàng nhanh', 'desc' => 'Giao hàng toàn quốc, đóng gói cẩn thận đảm bảo sản phẩm tươi ngon nhất.'],
                        ['title' => 'Cam kết chất lượng', 'desc' => 'Đổi trả 100% nếu sản phẩm không đạt chất lượng như cam kết với khách hàng.'],
                    ] as $v)
                        <div class="rounded-2xl border border-[var(--border)] bg-[var(--card)] p-6 hover:shadow-md transition-shadow">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-[var(--primary)]/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[var(--primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                            </div>
                            <h3 class="mb-2 font-semibold text-[var(--foreground)]">{{ $v['title'] }}</h3>
                            <p class="text-sm leading-relaxed text-[var(--muted-foreground)]">{{ $v['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Stores --}}
            <div>
                <div class="mb-8 text-center">
                    <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Hệ thống cửa hàng</p>
                    <h2 class="font-serif text-2xl font-bold text-[var(--foreground)] md:text-3xl">Tìm chúng tôi</h2>
                </div>
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="rounded-2xl border border-[var(--border)] bg-[var(--card)] p-6">
                        <h3 class="font-semibold text-[var(--foreground)] mb-3">Cửa hàng Bình Thuận</h3>
                        <p class="text-sm text-[var(--muted-foreground)] mb-2">QL1A, thôn An Bình, xã Sông Phan, huyện Hàm Tân, tỉnh Bình Thuận</p>
                        <a href="tel:0932460278" class="text-sm text-[var(--primary)] hover:underline">093 110 6090</a>
                    </div>
                    <div class="rounded-2xl border border-[var(--border)] bg-[var(--card)] p-6">
                        <h3 class="font-semibold text-[var(--foreground)] mb-3">Cửa hàng Đồng Nai</h3>
                        <p class="text-sm text-[var(--muted-foreground)] mb-2">E24, tổ 1, Khu Phố 2, Long Bình Tân, Biên Hòa, Đồng Nai</p>
                        <a href="tel:0932460278" class="text-sm text-[var(--primary)] hover:underline">086 2706090</a>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 font-medium text-[var(--primary)] hover:underline">
                        Xem thông tin liên hệ đầy đủ →
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
