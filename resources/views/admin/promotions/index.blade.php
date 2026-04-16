@extends('layouts.admin')

@section('title', 'Ưu đãi')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl font-semibold">Quản lý Ưu đãi</h1>
        <a href="{{ route('admin.promotions.create') }}" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">+ Thêm ưu đãi</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/40">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Hình</th>
                    <th class="px-4 py-3 text-left">Tên ưu đãi</th>
                    <th class="px-4 py-3 text-left">Loại</th>
                    <th class="px-4 py-3 text-left">Thời gian</th>
                    <th class="px-4 py-3 text-left">Trạng thái</th>
                    <th class="px-4 py-3 text-left"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border)]">
                @forelse ($promotions as $promo)
                    <tr class="hover:bg-[var(--muted)]/20">
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">{{ $promo->id }}</td>
                        <td class="px-4 py-3">
                            @if ($promo->image)
                                @php $src = str_starts_with($promo->image, 'http') ? $promo->image : asset(ltrim($promo->image, '/')); @endphp
                                <img src="{{ $src }}" class="h-12 w-20 rounded object-cover" alt="">
                            @else
                                <span class="text-[var(--muted-foreground)]">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $promo->name }}</td>
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">
                            @if ($promo->promo_type === 'date_range') Theo ngày
                            @elseif ($promo->promo_type === 'n_orders') Theo đơn
                            @else Hết quà
                            @endif
                        </td>
                        <td class="px-4 py-3 text-[var(--muted-foreground)] text-xs">{{ $promo->time_label }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $promo->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $promo->status === 'active' ? 'Hiện' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.promotions.edit', $promo) }}" class="text-[var(--primary)] hover:underline">Sửa</a>
                                <form action="{{ route('admin.promotions.destroy', $promo) }}" method="post" onsubmit="return confirm('Xóa ưu đãi này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-[var(--muted-foreground)]">Chưa có ưu đãi nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $promotions->links() }}</div>
@endsection
