<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;

Route::middleware(['web'])->group(function () {

    Route::get('/', function () {
        return view('welcome');
    });
    
    Route::prefix('admin')->name('admin.')->group(function () {
        
        Route::resource('products', ProductController::class);
    
    });

});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/admin/dashboard', function () {
    // You can return a view directly if the dashboard is static
    return view('admin.dashboard'); 
})->name('admin.admin_dashboard');

route::get('products', [ProductController::class, 'index'])->name('admin.products.index');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // This is the important part:
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    route::get('admin/categories', [CategoryController::class, 'add_category'])->name('admin.categories.add_category');
    
    // ... other admin routes
});

route::get('admin/products', [ProductController::class, 'add_product'])->name('admin.products.add_product');

route::get('admin/categories', [CategoryController::class, 'add_category'])->name('admin.categories.add_category');
