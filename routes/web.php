<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentCallbackController; // <--- JANGAN LUPA IMPORT INI
use Illuminate\Support\Facades\Route;
use App\Livewire\ProductList;
use App\Livewire\ProductDetail;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use App\Livewire\Admin\OrderIndex;
use App\Livewire\Admin\IngredientIndex;
use App\Livewire\Admin\IngredientForm;
use App\Livewire\Admin\ProductForm;


// --- RUTE UTAMA (PUBLIC) ---
Route::get('/', ProductList::class)->name('home');
Route::get('/product/{slug}', ProductDetail::class)->name('product.detail');
Route::get('/cart', Cart::class)->name('cart');
Route::get('/checkout', Checkout::class)->name('checkout');

// --- RUTE WEBHOOK (Jalur Khusus Midtrans) ---
// Taruh disini biar aman (Gak perlu login)
Route::post('payments/midtrans-notification', [PaymentCallbackController::class, 'receive']);

// --- RUTE AUTH / DASHBOARD (Harus Login) ---
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', OrderIndex::class)->name('dashboard');
    
    
    Route::get('/dashboard/pos', \App\Livewire\Admin\PosTransaction::class)->name('admin.pos');

    // Inventory Routes
    Route::get('/dashboard/inventory', IngredientIndex::class)->name('admin.inventory');
    
    // Tambah Bahan
    Route::get('/dashboard/inventory/create', IngredientForm::class)->name('admin.inventory.create');
    
    // Edit Bahan (Pake ID)
    Route::get('/dashboard/inventory/{id}/edit', IngredientForm::class)->name('admin.inventory.edit');

    // Product Routes
    Route::get('/dashboard/product/create', \App\Livewire\Admin\ProductForm::class)->name('admin.product.create');
    Route::get('/dashboard/product/{id}/edit', \App\Livewire\Admin\ProductForm::class)->name('admin.product.edit');

    // Product List (Menu Baru)
    Route::get('/dashboard/products', \App\Livewire\Admin\ProductIndex::class)->name('admin.products');

    // Create & Edit (Sudah ada kemarin, pastikan namanya match)
    Route::get('/dashboard/products/create', \App\Livewire\Admin\ProductForm::class)->name('admin.product.create');
    Route::get('/dashboard/products/{id}/edit', \App\Livewire\Admin\ProductForm::class)->name('admin.product.edit');

    // Finance
    Route::get('/dashboard/finance', \App\Livewire\Admin\FinanceIndex::class)->name('admin.finance');

    Route::get('/dashboard/inventory/restock', \App\Livewire\Admin\RestockForm::class)->name('admin.inventory.restock');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';