@extends('layouts.admin')
@section('title', 'Thêm bài viết')
@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.posts.index') }}" class="text-sm text-[var(--muted-foreground)] hover:underline">← Danh sách</a>
        <h1 class="mt-1 text-xl font-semibold">Thêm bài viết</h1>
    </div>
    @include('admin.posts.form')
@endsection
