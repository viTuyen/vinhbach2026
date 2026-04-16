@php
    $isEdit      = isset($post) && $post;
    $action      = $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store');
    $thumbUrl    = $isEdit && $post->thumbnail
                    ? (str_starts_with($post->thumbnail, 'http') ? $post->thumbnail : \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail))
                    : null;
@endphp

<link href="https://cdn.jsdelivr.net/npm/tinymce@6/skins/ui/oxide/skin.min.css" rel="stylesheet">

<form action="{{ $action }}" method="post" enctype="multipart/form-data"
      id="post-form" class="space-y-5 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div>
        <label class="mb-1 block text-sm font-medium">Tiêu đề <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required
               class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Slug <span class="text-xs text-[var(--muted-foreground)]">(để trống để tự tạo)</span></label>
            <input type="text" name="slug" value="{{ old('slug', $post->slug ?? '') }}"
                   class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Thumbnail</label>
            <div class="flex items-start gap-3">
                {{-- Preview --}}
                <div id="thumb-preview-wrap" class="{{ $thumbUrl ? '' : 'hidden' }} relative shrink-0">
                    <img id="thumb-preview" src="{{ $thumbUrl ?? '' }}" alt=""
                         class="rounded-lg object-cover border border-[var(--border)]" style="width:100px;height:100px">
                    <button type="button" id="thumb-remove"
                            class="absolute -right-2 -top-2 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-white shadow"
                            style="line-height:1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                {{-- Upload label --}}
                <label id="thumb-upload-label"
                       class="{{ $thumbUrl ? 'hidden' : '' }} flex cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed border-[var(--border)] text-xs text-[var(--muted-foreground)] hover:border-[var(--primary)] hover:text-[var(--primary)] transition-colors"
                       style="width:100px;height:100px;shrink:0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Chọn ảnh</span>
                    <input id="thumb-input" type="file" name="thumbnail" accept="image/*" class="sr-only">
                </label>
            </div>
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Mô tả ngắn</label>
        <textarea name="excerpt" rows="2"
                  class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
    </div>

    {{-- ===== Content — TinyMCE ===== --}}
    <div>
        <label class="mb-2 block text-sm font-medium">Nội dung bài viết</label>
        <textarea id="content-editor" name="content" class="sr-only">{{ old('content', $post->content ?? '') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Trạng thái</label>
            <select name="status" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
                <option value="active" @selected(old('status', $post->status ?? 'active') === 'active')>Hiển thị</option>
                <option value="off"    @selected(old('status', $post->status ?? '') === 'off')>Ẩn</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Ngày đăng</label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', isset($post) && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                   class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-[var(--primary)] px-5 py-2 text-sm font-medium text-[var(--primary-foreground)]">
            {{ $isEdit ? 'Cập nhật' : 'Lưu' }}
        </button>
        <a href="{{ route('admin.posts.index') }}" class="rounded-md border border-[var(--border)] px-5 py-2 text-sm hover:bg-[var(--muted)]">Hủy</a>
    </div>
</form>

{{-- TinyMCE (self-hosted via CDN, no API key required) --}}
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
(function () {
    const csrf       = document.querySelector('meta[name="csrf-token"]')?.content;
    const uploadUrl  = '{{ route('admin.posts.upload-image') }}';

    tinymce.init({
        selector: '#content-editor',
        base_url: 'https://cdn.jsdelivr.net/npm/tinymce@6',
        suffix: '.min',
        language: 'vi',
        language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@23.10.9/langs6/vi.js',
        height: 520,
        menubar: false,
        plugins: 'image link lists table code autoresize',
        toolbar: [
            'undo redo | blocks | bold italic underline | forecolor backcolor',
            'bullist numlist | alignleft aligncenter alignright | link image | table | code'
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
        skin: 'oxide',
        setup: function (editor) {
            // Sync nội dung vào textarea trước khi submit
            editor.on('change keyup', function () {
                editor.save();
            });
        },
    });

    // ===== Thumbnail preview =====
    const thumbInput  = document.getElementById('thumb-input');
    const thumbPrev   = document.getElementById('thumb-preview');
    const thumbWrap   = document.getElementById('thumb-preview-wrap');
    const thumbLabel  = document.getElementById('thumb-upload-label');
    const thumbRemove = document.getElementById('thumb-remove');

    thumbInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            thumbPrev.src = e.target.result;
            thumbWrap.classList.remove('hidden');
            thumbLabel.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });

    thumbRemove?.addEventListener('click', function () {
        thumbInput.value = '';
        thumbPrev.src = '';
        thumbWrap.classList.add('hidden');
        thumbLabel.classList.remove('hidden');
    });
})();
</script>
