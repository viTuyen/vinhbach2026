@extends('layouts.admin')

@section('title', 'Sửa danh mục')

@section('content')
    <h1 class="mb-6 font-serif text-2xl font-bold">Sửa danh mục</h1>
    <form action="{{ route('admin.categories.update', $category) }}" method="post" enctype="multipart/form-data" class="max-w-xl space-y-4 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
        @csrf
        @method('PUT')
        <div>
            <label class="mb-1 block text-sm">Tên</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm">Mô tả</label>
            <textarea name="description" rows="3" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">{{ old('description', $category->description) }}</textarea>
        </div>
        <div>
            <label class="mb-1 block text-sm">Ảnh</label>
            <input type="file" name="image" accept="image/*" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" data-preview-input="#category-preview-edit">
            @php
                $currentImage = old('image')
                    ? old('image')
                    : ($category->image
                        ? (str_starts_with($category->image, 'http') || str_starts_with($category->image, '/')
                            ? $category->image
                            : asset('storage/'.$category->image))
                        : '');
            @endphp
            <div class="mt-2">
                <img id="category-preview-edit" src="{{ $currentImage }}" alt="Preview category" class="{{ $currentImage ? '' : 'hidden' }} h-[100px] w-[100px] rounded-md border border-[var(--border)] object-cover">
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm">Số sản phẩm (hiển thị)</label>
            <input type="number" name="product_count" value="{{ old('product_count', $category->product_count) }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <button type="submit" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)]">Cập nhật</button>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const input = document.querySelector('[data-preview-input="#category-preview-edit"]');
    const preview = document.querySelector('#category-preview-edit');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (event) {
            preview.src = event.target?.result || '';
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
})();
</script>
@endpush
