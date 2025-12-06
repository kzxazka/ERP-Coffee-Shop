<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentCallbackController;

// Livewire Components (Public)
use App\Livewire\ProductList;
use App\Livewire\ProductDetail;
use App\Livewire\Cart;
use App\Livewire\Checkout;

// Livewire Components (Customer)
use App\Livewire\Customer\OrderTracker;

// Livewire Components (Admin)
use App\Livewire\Admin\OrderIndex;
use App\Livewire\Admin\PosTransaction;
use App\Livewire\Admin\IngredientIndex;
use App\Livewire\Admin\IngredientForm;
use App\Livewire\Admin\RestockForm;
use App\Livewire\Admin\ProductIndex;
use App\Livewire\Admin\ProductForm;
use App\Livewire\Admin\FinanceIndex;

/*
|--------------------------------------------------------------------------
| RUTE PUBLIK (Bisa diakses tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', ProductList::class)->name('home');
Route::get('/product/{slug}', ProductDetail::class)->name('product.detail');
Route::get('/cart', Cart::class)->name('cart');
Route::get('/checkout', Checkout::class)->name('checkout');

// Jalur Webhook Midtrans (Bypass CSRF di bootstrap/app.php)
Route::post('payments/midtrans-notification', [PaymentCallbackController::class, 'receive']);


/*
|--------------------------------------------------------------------------
| RUTE AUTHENTICATED (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // --- FITUR CUSTOMER ---
    Route::get('/order/track/{orderId}', OrderTracker::class)->name('customer.order.track');
    Route::get('/pesanan', \App\Livewire\Customer\OrderHistory::class)->name('customer.orders');

    // --- PROFIL USER ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- DASHBOARD ADMIN & STAFF (Perlu Verifikasi Email) ---
    Route::middleware('verified')->group(function () {
        
        // 1. Dashboard Utama (Daftar Pesanan)
        Route::get('/dashboard', OrderIndex::class)->name('dashboard');

        // 2. POS (Kasir Manual)
        Route::get('/dashboard/pos', PosTransaction::class)->name('admin.pos');

        // 3. Manajemen Menu (Produk)
        Route::get('/dashboard/products', ProductIndex::class)->name('admin.products');
        Route::get('/dashboard/products/create', ProductForm::class)->name('admin.product.create');
        Route::get('/dashboard/products/{id}/edit', ProductForm::class)->name('admin.product.edit');

        // 4. Inventory (Stok Bahan Baku)
        Route::get('/dashboard/inventory', IngredientIndex::class)->name('admin.inventory');
        Route::get('/dashboard/inventory/create', IngredientForm::class)->name('admin.inventory.create');
        Route::get('/dashboard/inventory/{id}/edit', IngredientForm::class)->name('admin.inventory.edit');
        Route::get('/dashboard/inventory/restock', RestockForm::class)->name('admin.inventory.restock');

        // 5. Keuangan
        Route::get('/dashboard/finance', FinanceIndex::class)->name('admin.finance');
    });

});

require __DIR__.'/auth.php';