@extends('layouts.admin')
@section('title', 'Thêm banner')
@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.banners.index') }}" class="text-sm text-[var(--muted-foreground)] hover:underline">← Danh sách</a>
        <h1 class="mt-1 text-xl font-semibold">Thêm banner</h1>
    </div>
    @include('admin.banners.form')
@endsection
