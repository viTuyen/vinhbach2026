@extends('layouts.admin')

@section('title', 'Danh mục')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-serif text-2xl font-bold">Danh mục</h1>
        <a href="{{ route('admin.categories.create') }}" class="rounded-md bg-[var(--primary)] px-4 py-2 text-sm font-medium text-[var(--primary-foreground)]">Thêm danh mục</a>
    </div>
    <div class="overflow-x-auto rounded-xl border border-[var(--border)] bg-[var(--card)]">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--muted)]/30">
                <tr>
                    <th class="px-4 py-3 font-medium">Tên</th>
                    <th class="px-4 py-3 font-medium">Slug</th>
                    <th class="px-4 py-3 font-medium">Số SP</th>
                    <th class="px-4 py-3 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="border-b border-[var(--border)]/60">
                        <td class="px-4 py-3">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-[var(--muted-foreground)]">{{ $category->slug }}</td>
                        <td class="px-4 py-3">{{ $category->product_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-[var(--primary)] hover:underline">Sửa</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="post" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="ml-2 text-red-600 hover:underline"
                                        onclick="openDeleteModal(this, '{{ addslashes($category->name) }}')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
