@php
    $isEdit = isset($product) && $product;
    $action = $isEdit ? route('admin.products.update', $product) : route('admin.products.store');
    $mainImgUrl = $isEdit ? $product->getImageUrl() : null;
    $extraImages = $isEdit ? ($product->images ?? []) : [];
@endphp


<form action="{{ $action }}" method="post" enctype="multipart/form-data" id="product-form"
      class="space-y-6 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Basic info --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Danh mục <span class="text-red-500">*</span></label>
            <select name="category_id" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? null) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Tên sản phẩm <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Slug <span class="text-xs text-[var(--muted-foreground)]">(để trống để tự tạo)</span></label>
            <input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Tồn kho</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? '') }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" placeholder="Để trống = không giới hạn">
        </div>
    </div>

    {{-- Contact only toggle --}}
    <div>
        <label class="flex items-center gap-2 text-sm font-medium">
            <input type="checkbox" name="contact_only" value="1" id="contact_only"
                   @checked(old('contact_only', $product->contact_only ?? false))
                   onchange="togglePriceFields()">
            Hiển thị "Liên hệ" thay vì giá
        </label>
    </div>

    {{-- Price fields --}}
    <div id="price_fields" class="{{ old('contact_only', $product->contact_only ?? false) ? 'hidden' : '' }} grid gap-4 sm:grid-cols-3">
        <div>
            <label class="mb-1 block text-sm font-medium">Giá (VNĐ)</label>
            <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Giá gốc</label>
            <input type="number" name="original_price" value="{{ old('original_price', $product->original_price ?? '') }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Giảm %</label>
            <input type="number" name="discount" value="{{ old('discount', $product->discount ?? '') }}" min="0" max="100" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Đánh giá (1–5)</label>
            <input type="number" name="rating" value="{{ old('rating', $product->rating ?? 5) }}" min="1" max="5" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Số đánh giá</label>
            <input type="number" name="reviews" value="{{ old('reviews', $product->reviews ?? 0) }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    {{-- ===== IMAGES ===== --}}
    <div class="space-y-4 rounded-lg border border-[var(--border)] p-4">
        <h3 class="text-sm font-semibold">Hình ảnh sản phẩm <span class="text-xs font-normal text-[var(--muted-foreground)]">(tối đa 10 ảnh phụ)</span></h3>

        {{-- Main image --}}
        <div>
            <p class="mb-2 text-xs font-medium uppercase tracking-wider text-[var(--muted-foreground)]">Ảnh chính</p>
            <div id="main-preview-wrap" class="{{ $mainImgUrl ? '' : 'hidden' }} relative mb-2 inline-block">
                <img id="main-preview" src="{{ $mainImgUrl ?? '' }}" alt="Ảnh chính"
                     class="rounded-lg object-cover border border-[var(--border)]" style="width:200px;height:200px;flex-shrink:0">
                <button type="button" id="main-remove"
                    class="absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-white hover:bg-red-600 transition-colors shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <label id="main-upload-label"
                   class="{{ $mainImgUrl ? 'hidden' : '' }} flex cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed border-[var(--border)] text-xs text-[var(--muted-foreground)] hover:border-[var(--primary)] hover:text-[var(--primary)] transition-colors" style="width:200px;height:200px;flex-shrink:0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Chọn ảnh</span>
                <input id="main-input" type="file" name="image" accept="image/*" class="sr-only">
            </label>
        </div>

        {{-- Extra images --}}
        <div>
            <p class="mb-2 text-xs font-medium uppercase tracking-wider text-[var(--muted-foreground)]">Ảnh phụ</p>
            <div id="extra-grid" class="flex flex-wrap gap-3">
                {{-- Existing extra images --}}
                @foreach ($extraImages as $path)
                    @php
                        $url = str_starts_with($path, 'http') ? $path : \Illuminate\Support\Facades\Storage::disk('public')->url($path);
                    @endphp
                    <div class="extra-item relative" data-path="{{ $path }}">
                        <img src="{{ $url }}" alt="" class="rounded-lg object-cover border border-[var(--border)]" style="width:200px;height:200px;flex-shrink:0">
                        <button type="button"
                            class="extra-remove absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-white hover:bg-red-600 transition-colors shadow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endforeach

                {{-- New images will be inserted here by JS --}}

                {{-- Add button --}}
                <label id="extra-add-btn"
                       class="flex cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed border-[var(--border)] text-xs text-[var(--muted-foreground)] hover:border-[var(--primary)] hover:text-[var(--primary)] transition-colors {{ count($extraImages) >= 10 ? 'hidden' : '' }}" style="width:200px;height:200px;flex-shrink:0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Thêm ảnh</span>
                    <input id="extra-input" type="file" name="extra_images[]" accept="image/*" multiple class="sr-only">
                </label>
            </div>
            <p class="mt-2 text-xs text-[var(--muted-foreground)]">Đã có <span id="img-count">{{ count($extraImages) }}</span>/10 ảnh phụ</p>
        </div>

        {{-- Hidden field to track removed extra images --}}
        <input type="hidden" name="removed_images" id="removed_images" value="[]">
    </div>

    {{-- ===== DESCRIPTION (TinyMCE) ===== --}}
    <div>
        <label class="mb-2 block text-sm font-medium">Mô tả sản phẩm</label>
        <textarea id="description-editor" name="description">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    {{-- Ingredients --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Thành phần</label>
        <textarea name="ingredients" rows="4" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" placeholder="Ví dụ: Thanh long ruột đỏ 100%, không chất bảo quản...">{{ old('ingredients', $product->ingredients ?? '') }}</textarea>
    </div>

    {{-- Usage --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Cách dùng</label>
        <textarea name="usage" rows="3" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" placeholder="Ví dụ: Rửa sạch, ăn trực tiếp hoặc chế biến...">{{ old('usage', $product->usage ?? '') }}</textarea>
    </div>

    {{-- Flags --}}
    <div class="flex flex-wrap gap-4">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_hot" value="1" @checked(old('is_hot', $product->is_hot ?? false))> HOT
        </label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->is_new ?? false))> Mới
        </label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))> Nổi bật (hiện trang chủ)
        </label>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-[var(--primary)] px-5 py-2 text-sm font-medium text-[var(--primary-foreground)]">{{ $isEdit ? 'Cập nhật' : 'Lưu' }}</button>
        <a href="{{ route('admin.products.index') }}" class="rounded-md border border-[var(--border)] px-5 py-2 text-sm hover:bg-[var(--muted)]">Hủy</a>
    </div>
</form>

{{-- TinyMCE --}}
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
(function () {
    // ===== TinyMCE description editor =====
    const csrf      = document.querySelector('meta[name="csrf-token"]')?.content;
    const uploadUrl = '{{ route('admin.products.upload-image') }}';

    tinymce.init({
        selector: '#description-editor',
        base_url: 'https://cdn.jsdelivr.net/npm/tinymce@6',
        suffix: '.min',
        language: 'vi',
        language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@23.10.9/langs6/vi.js',
        height: 420,
        menubar: false,
        plugins: 'image link lists table code autoresize',
        toolbar: [
            'undo redo | blocks | bold italic underline | forecolor backcolor',
            'bullist numlist | alignleft aligncenter alignright | link image | table | code',
        ],
        toolbar_mode: 'wrap',
        images_upload_handler: function (blobInfo) {
            return new Promise(function (resolve, reject) {
                const form = new FormData();
                form.append('image', blobInfo.blob(), blobInfo.filename());
                fetch(uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: form,
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.location) resolve(data.location);
                    else reject('Upload thất bại');
                })
                .catch(function () { reject('Upload thất bại'); });
            });
        },
        file_picker_types: 'image',
        automatic_uploads: true,
        convert_urls: false,
        relative_urls: false,
        content_style: 'body { font-family: sans-serif; font-size: 14px; line-height: 1.6; }',
        setup: function (editor) {
            editor.on('change keyup', function () { editor.save(); });
        },
    });

    // ===== Price toggle =====
    window.togglePriceFields = function () {
        document.getElementById('price_fields').classList.toggle(
            'hidden', document.getElementById('contact_only').checked
        );
    };

    // ===== Main image =====
    const mainInput  = document.getElementById('main-input');
    const mainPrev   = document.getElementById('main-preview');
    const mainWrap   = document.getElementById('main-preview-wrap');
    const mainLabel  = document.getElementById('main-upload-label');
    const mainRemove = document.getElementById('main-remove');

    mainInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            mainPrev.src = e.target.result;
            mainWrap.classList.remove('hidden');
            mainLabel.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });
    mainRemove?.addEventListener('click', () => {
        mainInput.value = '';
        mainPrev.src = '';
        mainWrap.classList.add('hidden');
        mainLabel.classList.remove('hidden');
    });

    // ===== Extra images =====
    const extraInput   = document.getElementById('extra-input');
    const extraGrid    = document.getElementById('extra-grid');
    const addBtn       = document.getElementById('extra-add-btn');
    const countSpan    = document.getElementById('img-count');
    const removedInput = document.getElementById('removed_images');

    let removedPaths = [];
    // New file objects (not yet uploaded)
    let newFiles = [];

    function getExistingCount() {
        return extraGrid.querySelectorAll('.extra-item').length;
    }

    function updateCount() {
        const total = getExistingCount() + newFiles.length;
        countSpan.textContent = total;
        addBtn.classList.toggle('hidden', total >= 10);
    }

    function makePreviewItem(src, isNew, index) {
        const wrap = document.createElement('div');
        wrap.className = isNew ? 'new-extra-item relative' : 'extra-item relative';
        if (isNew) wrap.dataset.index = index;

        const img = document.createElement('img');
        img.src = src;
        img.className = 'rounded-lg object-cover border border-[var(--border)]';
        img.style.cssText = 'width:200px;height:200px;flex-shrink:0';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-white hover:bg-red-600 transition-colors shadow';
        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';
        btn.addEventListener('click', () => {
            if (isNew) {
                newFiles.splice(index, 1);
                rebuildFileInput();
            }
            wrap.remove();
            updateCount();
        });

        wrap.appendChild(img);
        wrap.appendChild(btn);
        return wrap;
    }

    function rebuildFileInput() {
        // Rebuild the file input from newFiles array
        const dt = new DataTransfer();
        newFiles.forEach(f => dt.items.add(f));
        extraInput.files = dt.files;
        // Re-index new items
        extraGrid.querySelectorAll('.new-extra-item').forEach((el, i) => {
            el.dataset.index = i;
        });
    }

    extraInput?.addEventListener('change', function () {
        const slots = 10 - getExistingCount() - newFiles.length;
        const files = Array.from(this.files).slice(0, slots);
        files.forEach((file, i) => {
            const idx = newFiles.length;
            newFiles.push(file);
            const reader = new FileReader();
            reader.onload = e => {
                const item = makePreviewItem(e.target.result, true, idx);
                addBtn.before(item);
                updateCount();
            };
            reader.readAsDataURL(file);
        });
        // Reset input so same files can be selected again
        this.value = '';
        rebuildFileInput();
    });

    // Remove existing images
    extraGrid.querySelectorAll('.extra-item .extra-remove').forEach(btn => {
        btn.addEventListener('click', function () {
            const item = this.closest('.extra-item');
            const path = item.dataset.path;
            if (path) {
                removedPaths.push(path);
                removedInput.value = JSON.stringify(removedPaths);
            }
            item.remove();
            updateCount();
        });
    });

    updateCount();
})();
</script>

