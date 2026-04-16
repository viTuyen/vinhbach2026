@extends('layouts.admin')

@section('title', 'Sản phẩm')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-serif text-2xl font-bold">Sản phẩm</h1>
        <a href="{{ route('admin.products.create') }}" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)]">Thêm sản phẩm</a>
    </div>

    {{-- Filter bar --}}
    <form method="get" action="{{ route('admin.products.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="mb-1 block text-xs font-medium text-[var(--muted-foreground)]">Danh mục</label>
            <select name="category_id" class="rounded-md border border-[var(--border)] bg-[var(--card)] px-3 py-2 text-sm min-w-[160px]">
                <option value="">-- Tất cả --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-[var(--muted-foreground)]">Tìm theo tên</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nhập tên sản phẩm..."
                   class="rounded-md border border-[var(--border)] bg-[var(--card)] px-3 py-2 text-sm w-56">
        </div>
        <button type="submit" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)]">Lọc</button>
        @if (request('category_id') || request('search'))
            <a href="{{ route('admin.products.index') }}" class="rounded-md border border-[var(--border)] px-4 py-2 text-sm hover:bg-[var(--muted)]">Xóa lọc</a>
        @endif
    </form>

    {{-- Total count --}}
    <p class="mb-3 text-sm text-[var(--muted-foreground)]">
        Tổng: <span class="font-semibold text-[var(--foreground)]">{{ $total }}</span> sản phẩm
        @if ($products->total() !== $total)
            (đang lọc từ {{ $products->total() }})
        @endif
    </p>

    <div class="overflow-x-auto rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full min-w-[860px] text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/30">
                <tr>
                    <th class="px-4 py-3 font-medium w-16 text-[var(--muted-foreground)]">ID</th>
                    <th class="px-4 py-3 font-medium">Tên sản phẩm</th>
                    <th class="px-4 py-3 font-medium">Danh mục</th>
                    <th class="px-4 py-3 font-medium">Giá</th>
                    <th class="px-4 py-3 font-medium text-center w-32">Nổi bật</th>
                    <th class="px-4 py-3 font-medium w-28"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-b border-[var(--border)]/60 hover:bg-[var(--muted)]/20 transition-colors">
                        <td class="px-4 py-3 text-[var(--muted-foreground)] tabular-nums">{{ $product->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">{{ $product->category?->name }}</td>
                        <td class="px-4 py-3 tabular-nums">
                            @if ($product->contact_only)
                                <span class="text-[var(--muted-foreground)]">Liên hệ</span>
                            @else
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button
                                type="button"
                                data-product-id="{{ $product->id }}"
                                data-url="{{ route('admin.products.toggle-featured', $product) }}"
                                data-featured="{{ $product->is_featured ? '1' : '0' }}"
                                onclick="toggleFeatured(this)"
                                title="{{ $product->is_featured ? 'Bỏ nổi bật' : 'Đặt nổi bật' }}"
                                class="featured-btn inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-medium transition-colors
                                    {{ $product->is_featured
                                        ? 'bg-amber-100 text-amber-700 hover:bg-amber-200'
                                        : 'bg-[var(--muted)] text-[var(--muted-foreground)] hover:bg-[var(--muted)]/70' }}">
                                @if ($product->is_featured)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    Nổi bật
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                                    Thường
                                @endif
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-[var(--primary)] hover:underline">Sửa</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="post" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="ml-2 text-red-600 hover:underline"
                                        onclick="openDeleteModal(this, '{{ addslashes($product->name) }}')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[var(--muted-foreground)]">Không có sản phẩm nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>

@endsection

@push('scripts')
<script>
function toggleFeatured(btn) {
    const url   = btn.dataset.url;
    const csrf  = document.querySelector('meta[name="csrf-token"]')?.content;

    btn.disabled = true;

    fetch(url, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
        },
    })
    .then(r => r.json())
    .then(data => {
        const isFeatured = data.is_featured;
        btn.dataset.featured = isFeatured ? '1' : '0';

        if (isFeatured) {
            btn.className = btn.className
                .replace('bg-[var(--muted)] text-[var(--muted-foreground)] hover:bg-[var(--muted)]/70', '')
                + ' bg-amber-100 text-amber-700 hover:bg-amber-200';
            btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg> Nổi bật`;
            btn.title = 'Bỏ nổi bật';
        } else {
            btn.className = btn.className
                .replace('bg-amber-100 text-amber-700 hover:bg-amber-200', '')
                + ' bg-[var(--muted)] text-[var(--muted-foreground)] hover:bg-[var(--muted)]/70';
            btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg> Thường`;
            btn.title = 'Đặt nổi bật';
        }
    })
    .catch(() => alert('Có lỗi xảy ra, vui lòng thử lại.'))
    .finally(() => { btn.disabled = false; });
}

</script>
@endpush
