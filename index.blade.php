@extends('layouts.admin')

@section('title', 'Products - MiniShop')
@section('page_heading', 'Danh sách Products')

@section('content')
    <style>
        /* Khống chế kích thước nút phân trang và icon SVG của Laravel */
        .pagination-container nav div:first-child {
            display: none; /* Ẩn bớt text "Showing 1 to 10 of 28 results" nếu bị vỡ layout */
        }
        .pagination-container svg {
            width: 16px !important;
            height: 16px !important;
            display: inline-block;
        }
        .pagination-container nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pagination-container a, .pagination-container span {
            padding: 5px 10px;
            border: 1px solid #ccc;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>

    <a href="{{ route('admin.products.create') }}" class="btn">+ Thêm mới</a>

    <table class="table-custom">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td>{{ number_format($product->price) }} VNĐ</td>
                    <td><a href="#">Sửa</a> | <a href="#">Xóa</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Không có sản phẩm nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Bọc phần phân trang trong div có class pagination-container --}}
    <div class="pagination-container" style="margin-top: 15px;">
        {{ $products->links() }}
    </div>
@endsection