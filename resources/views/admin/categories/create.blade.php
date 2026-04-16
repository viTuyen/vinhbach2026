@extends('layouts.admin')

@section('title', 'Thêm danh mục')

@section('content')
    <h1 class="mb-6 font-serif text-2xl font-bold">Thêm danh mục</h1>
    <form action="{{ route('admin.categories.store') }}" method="post" enctype="multipart/form-data" class="max-w-xl space-y-4 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
        @csrf
        <div>
            <label class="mb-1 block text-sm">Tên</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm">Slug (để trống để tự tạo)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm">Mô tả</label>
            <textarea name="description" rows="3" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="mb-1 block text-sm">Ảnh</label>
            <input type="file" name="image" accept="image/*" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" data-preview-input="#category-preview-create">
            <div class="mt-2">
                <img id="category-preview-create" src="" alt="Preview category" class="hidden h-[100px] w-[100px] rounded-md border border-[var(--border)] object-cover">
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm">Số sản phẩm (hiển thị)</label>
            <input type="number" name="product_count" value="{{ old('product_count', 0) }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <button type="submit" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)]">Lưu</button>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    const input = document.querySelector('[data-preview-input="#category-preview-create"]');
    const preview = document.querySelector('#category-preview-create');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) {
            preview.src = '';
            preview.classList.add('hidden');
            return;
        }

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
