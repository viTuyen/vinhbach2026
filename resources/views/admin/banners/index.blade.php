@extends('layouts.admin')

@section('title', 'Banners')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl font-semibold">Quản lý Banner</h1>
        <a href="{{ route('admin.banners.create') }}" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">+ Thêm banner</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/40">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Hình</th>
                    <th class="px-4 py-3 text-left">Tiêu đề</th>
                    <th class="px-4 py-3 text-left">Nút</th>
                    <th class="px-4 py-3 text-left">Thứ tự</th>
                    <th class="px-4 py-3 text-left">Trạng thái</th>
                    <th class="px-4 py-3 text-left"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border)]">
                @forelse ($banners as $banner)
                    <tr class="hover:bg-[var(--muted)]/20">
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">{{ $banner->id }}</td>
                        <td class="px-4 py-3">
                            @if ($banner->image)
                                <img src="{{ $banner->getImageUrl() }}" class="h-12 w-20 rounded object-cover" alt="">
                            @else
                                <span class="text-[var(--muted-foreground)]">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $banner->title }}</td>
                        <td class="px-4 py-3">
                            @if ($banner->button_type === 'none')
                                <span class="text-[var(--muted-foreground)]">Không có</span>
                            @elseif ($banner->button_type === 'order')
                                <span>Đặt hàng ngay</span>
                                @if ($banner->buttonCategory)
                                    <span class="text-[var(--muted-foreground)]"> ({{ $banner->buttonCategory->name }})</span>
                                @endif
                            @elseif ($banner->button_type === 'explore')
                                <span>Khám phá ngay</span>
                                @if ($banner->buttonProduct)
                                    <span class="text-[var(--muted-foreground)]"> ({{ $banner->buttonProduct->name }})</span>
                                @endif
                            @elseif ($banner->button_type === 'promotion')
                                <span>Xem ưu đãi</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $banner->sort_order }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $banner->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $banner->is_active ? 'Hiện' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="text-[var(--primary)] hover:underline">Sửa</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="post" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="text-red-600 hover:underline"
                                            onclick="openDeleteModal(this, '{{ addslashes($banner->title) }}')">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-[var(--muted-foreground)]">Chưa có banner nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
