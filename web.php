<?php

use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\Product;

// Redirect trang chủ về trang dashboard admin
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// [EXPECT 1 & 2] Lab Routes phục vụ test Checkpoint
Route::prefix('lab')->group(function () {
    // Thỏa mãn EXPECT: nested category.name present
    Route::get('/products-with-category', function () {
        return response()->json(Product::with('category')->get(), 200);
    });

    // Thỏa mãn EXPECT: sum products_count = 28
    Route::get('/categories-with-count', function () {
        return response()->json(Category::withCount('products')->get(), 200);
    });
});

// Nhóm các route Admin
Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // 1. Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // 2. Flash Demo
    Route::get('/flash-demo', function () {
        return redirect()->route('admin.dashboard')
            ->with('success', 'Layout OK – san sang Migration');
    })->name('flash-demo');

    // 3. Quản lý Categories
    Route::get('/categories', function () {
        // [EXPECT 2] Load số lượng sản phẩm bằng withCount
        $categories = Category::withCount('products')->get();
        return view('admin.categories.index', compact('categories'));
    })->name('categories.index');

    Route::get('/categories/create', function () {
        return view('admin.categories.create');
    })->name('categories.create');

    // Chi tiết danh mục kèm danh sách sản phẩm thuộc danh mục
    Route::get('/categories/{category}', function (Category $category) {
        $category->load('products');
        return view('admin.categories.show', compact('category'));
    })->name('categories.show');

    // 4. Quản lý Products
    Route::get('/products', function () {
        // [EXPECT 1 & 3] Eager loading category để lấy name thật + Phân trang
        $products = Product::with('category')->orderBy('name')->paginate(10);
        return view('admin.products.index', compact('products'));
    })->name('products.index');

    Route::get('/products/create', function () {
        return view('admin.products.create');
    })->name('products.create');

    // 5. Trang About
    Route::get('/about', function () {
        return view('admin.about');
    })->name('about');

    // 6. Test Database
    Route::get('/test-db', function () {
        $categories = Category::with('products')->get();
        return response()->json([
            'total_categories' => Category::count(),
            'total_products'   => Product::count(),
            'data'             => $categories
        ]);
    })->name('test-db');
});