<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · Đặc sản Vinh Bách</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--muted)]/40 text-[var(--foreground)]">
    <div class="flex min-h-screen">
        <aside class="hidden w-56 shrink-0 border-r border-[var(--border)] bg-[var(--card)] p-4 md:block">
            <p class="mb-6 font-serif text-lg font-bold">Admin</p>
            <nav class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Tổng quan</a>
                <a href="{{ route('admin.categories.index') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Danh mục</a>
                <a href="{{ route('admin.products.index') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Sản phẩm</a>
                <a href="{{ route('admin.banners.index') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Banner</a>
                <a href="{{ route('admin.promotions.index') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Ưu đãi</a>
                <a href="{{ route('admin.posts.index') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Bài viết</a>
                <a href="{{ route('admin.dealers.index') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Đại lý</a>
                <a href="{{ route('admin.orders.index') }}" class="block rounded-md px-3 py-2 hover:bg-[var(--muted)]">Đơn hàng</a>
            </nav>
            <form action="{{ route('admin.logout') }}" method="post" class="mt-8">
                @csrf
                <button type="submit" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-left text-sm hover:bg-[var(--muted)]">Đăng xuất</button>
            </form>
        </aside>
        <main class="flex-1 p-4 md:p-8">
            @if (session('success'))
                <p class="mb-4 rounded-lg border border-[var(--primary)]/30 bg-[var(--primary)]/10 px-4 py-2 text-sm">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">{{ session('error') }}</p>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')

    {{-- Shared delete-confirmation modal --}}
    <div id="delete-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center"
         role="dialog" aria-modal="true">
        <div class="w-full max-w-sm rounded-xl border border-[var(--border)] bg-[var(--card)] p-6 shadow-2xl">
            <h2 class="mb-2 text-base font-semibold">Xác nhận xóa</h2>
            <p class="mb-6 text-sm text-[var(--muted-foreground)]">
                Bạn đang muốn xóa <span id="delete-item-name" class="font-medium text-[var(--foreground)]"></span> phải không?
            </p>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeDeleteModal()"
                        class="rounded-md border border-[var(--border)] px-4 py-2 text-sm transition-colors hover:bg-[var(--muted)]">
                    Không
                </button>
                <button type="button" id="delete-confirm-btn"
                        class="rounded-md px-4 py-2 text-sm font-medium transition-colors"
                        style="background:#dc2626;color:#fff"
                        onmouseover="this.style.background='#b91c1c'"
                        onmouseout="this.style.background='#dc2626'">
                    Đúng vậy, Xóa
                </button>
            </div>
        </div>
    </div>
    <script>
    (function () {
        const modal   = document.getElementById('delete-modal');
        const nameEl  = document.getElementById('delete-item-name');
        const confirm = document.getElementById('delete-confirm-btn');
        let pendingForm = null;

        window.openDeleteModal = function (btn, name) {
            pendingForm = btn.closest('form');
            nameEl.textContent = name;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.closeDeleteModal = function () {
            pendingForm = null;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        confirm.addEventListener('click', function () {
            if (pendingForm) pendingForm.submit();
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeDeleteModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDeleteModal();
        });
    })();
    </script>
</body>
</html>
