@extends('layouts.admin')
@section('content')
<div class="container py-4">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Danh mục: {{ $category->name }}</h3>
        </div>
        <div class="card-body">
            <p><strong>Mô tả:</strong> {{ $category->description ?? 'Không có mô tả' }}</p>
            <p><strong>Tổng số sản phẩm:</strong> {{ $category->products_count }}</p>
        </div>
    </div>
    <h4>Sản phẩm thuộc danh mục</h4>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
            </tr>
        </thead>
        <tbody>
            @forelse($category->products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price, 0, ',', '.') }} VNĐ</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Không có sản phẩm nào trong danh mục này.</td>
                </tr>
            @endforelse
        </tbody>
</div>
@endsection