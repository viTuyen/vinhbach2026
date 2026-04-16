@extends('layouts.admin')
@section('title', 'Sửa ưu đãi')
@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.promotions.index') }}" class="text-sm text-[var(--muted-foreground)] hover:underline">← Danh sách</a>
        <h1 class="mt-1 text-xl font-semibold">Sửa ưu đãi: {{ $promotion->name }}</h1>
    </div>
    @include('admin.promotions.form')
@endsection
