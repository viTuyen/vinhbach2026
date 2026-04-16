@extends('layouts.admin')
@section('title', 'Sửa bài viết')
@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.posts.index') }}" class="text-sm text-[var(--muted-foreground)] hover:underline">← Danh sách</a>
        <h1 class="mt-1 text-xl font-semibold">Sửa bài viết: {{ $post->title }}</h1>
    </div>
    @include('admin.posts.form')
@endsection
