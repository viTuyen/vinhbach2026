@extends('layouts.admin')

@section('title', 'Thêm sản phẩm')

@section('content')
    <h1 class="mb-6 font-serif text-2xl font-bold">Thêm sản phẩm</h1>
    @include('admin.products.form', ['product' => null, 'categories' => $categories])
@endsection
