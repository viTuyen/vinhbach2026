{{--
    Reusable image upload widget with preview.
    Props:
        $imgName      - input name attribute (e.g. 'image', 'thumbnail')
        $imgLabel     - label text
        $imgCurrent   - current image URL (nullable) for edit forms
        $imgId        - unique id prefix (default: same as $imgName)
--}}
@php
    $imgId      = $imgId ?? $imgName;
    $previewId  = 'prev-'.$imgId;
    $wrapId     = 'wrap-'.$imgId;
    $labelId    = 'lbl-'.$imgId;
    $inputId    = 'inp-'.$imgId;
    $removeId   = 'rm-'.$imgId;
@endphp

<div>
    <label class="mb-2 block text-sm font-medium">{{ $imgLabel }}</label>

    {{-- Preview --}}
    <div id="{{ $wrapId }}" class="{{ $imgCurrent ? '' : 'hidden' }} relative mb-2 inline-block">
        <img id="{{ $previewId }}" src="{{ $imgCurrent ?? '' }}" alt="Preview"
             class="h-36 w-56 rounded-lg object-cover border border-[var(--border)]">
        <button type="button" id="{{ $removeId }}"
            class="absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-white hover:bg-red-600 shadow transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Upload zone --}}
    <label id="{{ $labelId }}"
           class="{{ $imgCurrent ? 'hidden' : '' }} flex w-56 cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-[var(--border)] py-6 text-sm text-[var(--muted-foreground)] transition-colors hover:border-[var(--primary)] hover:text-[var(--primary)]">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-center leading-tight"><span class="font-medium text-[var(--primary)]">Chọn ảnh</span><br>PNG, JPG, WEBP · 5MB</span>
        <input id="{{ $inputId }}" type="file" name="{{ $imgName }}" accept="image/*" class="sr-only">
    </label>
</div>

<script>
(function () {
    const input  = document.getElementById('{{ $inputId }}');
    const prev   = document.getElementById('{{ $previewId }}');
    const wrap   = document.getElementById('{{ $wrapId }}');
    const lbl    = document.getElementById('{{ $labelId }}');
    const rm     = document.getElementById('{{ $removeId }}');

    input?.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => { prev.src = e.target.result; wrap.classList.remove('hidden'); lbl.classList.add('hidden'); };
        reader.readAsDataURL(file);
    });
    rm?.addEventListener('click', () => {
        input.value = ''; prev.src = '';
        wrap.classList.add('hidden'); lbl.classList.remove('hidden');
    });

    // Drag & drop
    lbl?.addEventListener('dragover', e => { e.preventDefault(); lbl.classList.add('border-[var(--primary)]'); });
    lbl?.addEventListener('dragleave', () => lbl.classList.remove('border-[var(--primary)]'));
    lbl?.addEventListener('drop', e => {
        e.preventDefault(); lbl.classList.remove('border-[var(--primary)]');
        const file = e.dataTransfer.files[0];
        if (!file?.type.startsWith('image/')) return;
        const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
        input.dispatchEvent(new Event('change'));
    });
})();
</script>
