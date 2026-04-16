@extends('layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
    <h1 class="mb-6 font-serif text-2xl font-bold">Sửa sản phẩm</h1>
    @include('admin.products.form', ['product' => $product, 'categories' => $categories])
@endsection
