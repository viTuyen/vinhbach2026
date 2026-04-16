@extends('layouts.admin')
@section('title', 'Thêm đại lý')
@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.dealers.index') }}" class="text-sm text-[var(--muted-foreground)] hover:underline">← Danh sách</a>
        <h1 class="mt-1 text-xl font-semibold">Thêm đại lý</h1>
    </div>
    @include('admin.dealers.form')
@endsection
