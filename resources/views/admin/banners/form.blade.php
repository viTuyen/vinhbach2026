@php
    $isEdit = isset($banner) && $banner;
    $action = $isEdit ? route('admin.banners.update', $banner) : route('admin.banners.store');
    $currentImage = $isEdit ? $banner->getImageUrl() : null;
@endphp
<form action="{{ $action }}" method="post" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Tiêu đề <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Subtitle</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle ?? '') }}" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Mô tả ngắn</label>
        <textarea name="description" rows="2" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">{{ old('description', $banner->description ?? '') }}</textarea>
    </div>

    {{-- Image upload with preview --}}
    <div>
        <label class="mb-2 block text-sm font-medium">Hình ảnh banner</label>

        {{-- Preview area --}}
        <div id="img-preview-wrap" class="{{ $currentImage ? '' : 'hidden' }} mb-3 relative w-full max-w-sm">
            <img id="img-preview" src="{{ $currentImage ?? '' }}"
                 alt="Preview" class="h-40 w-full rounded-lg object-cover border border-[var(--border)]">
            <button type="button" id="img-remove"
                class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-[var(--foreground)]/60 text-white hover:bg-[var(--foreground)] transition-colors"
                title="Xóa ảnh">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Upload button --}}
        <label id="img-upload-label"
               class="{{ $currentImage ? 'hidden' : '' }} flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-[var(--border)] bg-[var(--muted)]/30 px-6 py-8 text-sm text-[var(--muted-foreground)] transition-colors hover:border-[var(--primary)] hover:text-[var(--primary)]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span><span class="font-medium text-[var(--primary)]">Nhấn để chọn ảnh</span> hoặc kéo thả vào đây</span>
            <span class="text-xs">PNG, JPG, WEBP — Tối đa 5MB</span>
            <input id="img-input" type="file" name="image" accept="image/*" class="sr-only">
        </label>

        {{-- Hidden flag to clear image --}}
        <input type="hidden" name="image_cleared" id="image_cleared" value="0">
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Loại nút</label>
            <select name="button_type" id="button_type" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" onchange="toggleButtonOptions()">
                <option value="none" @selected(old('button_type', $banner->button_type ?? 'none') === 'none')>Không có nút</option>
                <option value="order" @selected(old('button_type', $banner->button_type ?? '') === 'order')>Đặt hàng ngay</option>
                <option value="explore" @selected(old('button_type', $banner->button_type ?? '') === 'explore')>Khám phá ngay</option>
                <option value="promotion" @selected(old('button_type', $banner->button_type ?? '') === 'promotion')>Xem ưu đãi</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Thứ tự hiển thị</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div id="opt_order" class="{{ old('button_type', $banner->button_type ?? 'none') === 'order' ? '' : 'hidden' }}">
        <label class="mb-1 block text-sm font-medium">Danh mục (Đặt hàng ngay)</label>
        <select name="button_category_id" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
            <option value="">-- Tất cả sản phẩm --</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('button_category_id', $banner->button_category_id ?? null) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <div id="opt_explore" class="{{ old('button_type', $banner->button_type ?? 'none') === 'explore' ? '' : 'hidden' }}">
        <label class="mb-1 block text-sm font-medium">Sản phẩm (Khám phá ngay)</label>
        <select name="button_product_id" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
            <option value="">-- Chọn sản phẩm --</option>
            @foreach ($products as $p)
                <option value="{{ $p->id }}" @selected(old('button_product_id', $banner->button_product_id ?? null) == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))>
            Hiển thị banner
        </label>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-[var(--primary)] px-5 py-2 text-sm font-medium text-[var(--primary-foreground)]">{{ $isEdit ? 'Cập nhật' : 'Lưu' }}</button>
        <a href="{{ route('admin.banners.index') }}" class="rounded-md border border-[var(--border)] px-5 py-2 text-sm hover:bg-[var(--muted)]">Hủy</a>
    </div>
</form>

<script>
(function () {
    const input = document.getElementById('img-input');
    const preview = document.getElementById('img-preview');
    const previewWrap = document.getElementById('img-preview-wrap');
    const uploadLabel = document.getElementById('img-upload-label');
    const removeBtn = document.getElementById('img-remove');
    const clearedFlag = document.getElementById('image_cleared');

    function showPreview(src) {
        preview.src = src;
        previewWrap.classList.remove('hidden');
        uploadLabel.classList.add('hidden');
    }

    function showUpload() {
        preview.src = '';
        previewWrap.classList.add('hidden');
        uploadLabel.classList.remove('hidden');
        input.value = '';
        clearedFlag.value = '1';
    }

    input?.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => showPreview(e.target.result);
        reader.readAsDataURL(file);
        clearedFlag.value = '0';
    });

    removeBtn?.addEventListener('click', showUpload);

    // Drag & drop
    uploadLabel?.addEventListener('dragover', e => { e.preventDefault(); uploadLabel.classList.add('border-[var(--primary)]'); });
    uploadLabel?.addEventListener('dragleave', () => uploadLabel.classList.remove('border-[var(--primary)]'));
    uploadLabel?.addEventListener('drop', e => {
        e.preventDefault();
        uploadLabel.classList.remove('border-[var(--primary)]');
        const file = e.dataTransfer.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        // Assign to input
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        input.dispatchEvent(new Event('change'));
    });
})();

function toggleButtonOptions() {
    const val = document.getElementById('button_type').value;
    document.getElementById('opt_order').classList.toggle('hidden', val !== 'order');
    document.getElementById('opt_explore').classList.toggle('hidden', val !== 'explore');
}
</script>
