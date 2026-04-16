@extends('layouts.admin')

@section('title', 'Bài viết')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-xl font-semibold">Quản lý Bài viết</h1>
        <a href="{{ route('admin.posts.create') }}" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">+ Thêm bài viết</a>
    </div>

    <form method="get" action="{{ route('admin.posts.index') }}" class="mb-4 flex items-end gap-3">
        <div>
            <label class="mb-1 block text-xs font-medium text-[var(--muted-foreground)]">Tìm kiếm</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Tiêu đề hoặc mô tả ngắn..."
                   class="rounded-md border border-[var(--border)] bg-[var(--card)] px-3 py-2 text-sm w-72">
        </div>
        <button type="submit" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)]">Tìm</button>
        @if (request('search'))
            <a href="{{ route('admin.posts.index') }}" class="rounded-md border border-[var(--border)] px-4 py-2 text-sm hover:bg-[var(--muted)]">Xóa</a>
        @endif
    </form>

    <div class="overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/40">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Thumbnail</th>
                    <th class="px-4 py-3 text-left">Tiêu đề</th>
                    <th class="px-4 py-3 text-left">Trạng thái</th>
                    <th class="px-4 py-3 text-left">Ngày đăng</th>
                    <th class="px-4 py-3 text-left"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border)]">
                @forelse ($posts as $post)
                    <tr class="hover:bg-[var(--muted)]/20">
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">{{ $post->id }}</td>
                        <td class="px-4 py-3">
                            @if ($post->getThumbnailUrl())
                                <img src="{{ $post->getThumbnailUrl() }}" class="h-12 w-20 rounded object-cover" alt="">
                            @else
                                <span class="text-[var(--muted-foreground)]">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">
                            {{ $post->title }}
                            <p class="text-xs text-[var(--muted-foreground)]">{{ $post->slug }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $post->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $post->status === 'active' ? 'Hiện' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">
                            {{ $post->published_at ? $post->published_at->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('posts.show', $post->slug) }}" target="_blank" class="text-[var(--muted-foreground)] hover:underline text-xs">Xem</a>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="text-[var(--primary)] hover:underline">Sửa</a>
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="post" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="text-red-600 hover:underline"
                                            onclick="openDeleteModal(this, '{{ addslashes($post->title) }}')">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-[var(--muted-foreground)]">Chưa có bài viết nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
@endsection
