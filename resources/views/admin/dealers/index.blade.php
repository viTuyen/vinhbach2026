@extends('layouts.admin')

@section('title', 'Đại lý')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-xl font-semibold">Quản lý Đại lý</h1>
        <a href="{{ route('admin.dealers.create') }}" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">+ Thêm đại lý</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/40">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Tên đại lý</th>
                    <th class="px-4 py-3 text-left">Khu vực</th>
                    <th class="px-4 py-3 text-left">Điện thoại</th>
                    <th class="px-4 py-3 text-left">Sản phẩm</th>
                    <th class="px-4 py-3 text-left">Trạng thái</th>
                    <th class="px-4 py-3 text-left"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border)]">
                @forelse ($dealers as $dealer)
                    <tr class="hover:bg-[var(--muted)]/20">
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">{{ $dealer->id }}</td>
                        <td class="px-4 py-3 font-medium">
                            {{ $dealer->name }}
                            <p class="text-xs text-[var(--muted-foreground)]">{{ Str::limit($dealer->address, 50) }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $dealer->region_label }}</td>
                        <td class="px-4 py-3">{{ $dealer->phone }}</td>
                        <td class="px-4 py-3 text-xs text-[var(--muted-foreground)]">{{ Str::limit($dealer->products_supplied, 40) ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $dealer->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $dealer->is_active ? 'Hoạt động' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.dealers.edit', $dealer) }}" class="text-[var(--primary)] hover:underline">Sửa</a>
                                <form action="{{ route('admin.dealers.destroy', $dealer) }}" method="post" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="text-red-600 hover:underline"
                                            onclick="openDeleteModal(this, '{{ addslashes($dealer->name) }}')">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-[var(--muted-foreground)]">Chưa có đại lý nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $dealers->links() }}</div>
@endsection
