@php
    $isEdit = isset($dealer) && $dealer;
    $action = $isEdit ? route('admin.dealers.update', $dealer) : route('admin.dealers.store');
@endphp
<form action="{{ $action }}" method="post" class="space-y-5 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Tên đại lý <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $dealer->name ?? '') }}" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Điện thoại <span class="text-red-500">*</span></label>
            <input type="text" name="phone" value="{{ old('phone', $dealer->phone ?? '') }}" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Địa chỉ <span class="text-red-500">*</span></label>
        <textarea name="address" rows="2" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">{{ old('address', $dealer->address ?? '') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Khu vực <span class="text-red-500">*</span></label>
            <select name="region" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
                <option value="north" @selected(old('region', $dealer->region ?? '') === 'north')>Miền Bắc</option>
                <option value="central" @selected(old('region', $dealer->region ?? '') === 'central')>Miền Trung</option>
                <option value="south" @selected(old('region', $dealer->region ?? '') === 'south')>Miền Nam</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Thứ tự</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $dealer->sort_order ?? 0) }}" min="0" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Sản phẩm cung cấp</label>
        <textarea name="products_supplied" rows="2" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" placeholder="Ví dụ: Thanh long, Đu đủ">{{ old('products_supplied', $dealer->products_supplied ?? '') }}</textarea>
    </div>

    <div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $dealer->is_active ?? true))>
            Đang hoạt động
        </label>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-[var(--primary)] px-5 py-2 text-sm font-medium text-[var(--primary-foreground)]">{{ $isEdit ? 'Cập nhật' : 'Lưu' }}</button>
        <a href="{{ route('admin.dealers.index') }}" class="rounded-md border border-[var(--border)] px-5 py-2 text-sm hover:bg-[var(--muted)]">Hủy</a>
    </div>
</form>
