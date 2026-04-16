@php
    $isEdit = isset($promotion) && $promotion;
    $action = $isEdit ? route('admin.promotions.update', $promotion) : route('admin.promotions.store');
@endphp
<form action="{{ $action }}" method="post" class="space-y-5 rounded-xl border border-[var(--border)] bg-[var(--card)] p-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
            <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div>
        <label class="mb-1 block text-sm font-medium">Tên ưu đãi <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $promotion->name ?? '') }}" required class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Điều kiện áp dụng</label>
        <textarea name="conditions" rows="3" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">{{ old('conditions', $promotion->conditions ?? '') }}</textarea>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Hình ảnh (đường dẫn / URL)</label>
        <input type="text" name="image" value="{{ old('image', $promotion->image ?? '') }}" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Loại thời gian ưu đãi</label>
        <select name="promo_type" id="promo_type" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm" onchange="togglePromoOptions()">
            <option value="date_range" @selected(old('promo_type', $promotion->promo_type ?? 'date_range') === 'date_range')>Theo ngày (từ ngày – đến ngày)</option>
            <option value="n_orders" @selected(old('promo_type', $promotion->promo_type ?? '') === 'n_orders')>N đơn hàng đầu tiên</option>
            <option value="while_supplies" @selected(old('promo_type', $promotion->promo_type ?? '') === 'while_supplies')>Trong khi còn quà</option>
        </select>
    </div>

    <div id="opt_date_range" class="{{ in_array(old('promo_type', $promotion->promo_type ?? 'date_range'), ['date_range']) ? '' : 'hidden' }} grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Ngày bắt đầu</label>
            <input type="date" name="start_date" value="{{ old('start_date', isset($promotion) && $promotion->start_date ? $promotion->start_date->format('Y-m-d') : '') }}" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Ngày kết thúc</label>
            <input type="date" name="end_date" value="{{ old('end_date', isset($promotion) && $promotion->end_date ? $promotion->end_date->format('Y-m-d') : '') }}" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
        </div>
    </div>

    <div id="opt_n_orders" class="{{ old('promo_type', $promotion->promo_type ?? '') === 'n_orders' ? '' : 'hidden' }}">
        <label class="mb-1 block text-sm font-medium">Số đơn hàng</label>
        <input type="number" name="n_orders" value="{{ old('n_orders', $promotion->n_orders ?? '') }}" min="1" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Trạng thái</label>
        <select name="status" class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm">
            <option value="active" @selected(old('status', $promotion->status ?? 'active') === 'active')>Hiển thị</option>
            <option value="off" @selected(old('status', $promotion->status ?? '') === 'off')>Ẩn</option>
        </select>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-[var(--primary)] px-5 py-2 text-sm font-medium text-[var(--primary-foreground)]">{{ $isEdit ? 'Cập nhật' : 'Lưu' }}</button>
        <a href="{{ route('admin.promotions.index') }}" class="rounded-md border border-[var(--border)] px-5 py-2 text-sm hover:bg-[var(--muted)]">Hủy</a>
    </div>
</form>

<script>
function togglePromoOptions() {
    const val = document.getElementById('promo_type').value;
    document.getElementById('opt_date_range').classList.toggle('hidden', val !== 'date_range');
    document.getElementById('opt_n_orders').classList.toggle('hidden', val !== 'n_orders');
}
</script>
