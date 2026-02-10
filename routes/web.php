<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FarmerDashboardController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Farmer\FarmController;
use App\Http\Controllers\Farmer\FruitBatchController;
use App\Http\Controllers\Farmer\ProductListingController;
use App\Http\Controllers\Buyer\ProductController;
use App\Http\Controllers\Buyer\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect authenticated users to role-specific dashboard
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isFarmer()) {
        return redirect()->route('farmer.dashboard');
    } elseif ($user->isBuyer()) {
        return redirect()->route('buyer.dashboard');
    } elseif ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Farmer routes
Route::middleware(['auth', 'role:farmer'])->prefix('farmer')->name('farmer.')->group(function () {
    Route::get('/dashboard', [FarmerDashboardController::class, 'index'])->name('dashboard');
    Route::resource('farms', FarmController::class);
    Route::resource('listings', ProductListingController::class);
    Route::resource('batches', App\Http\Controllers\Farmer\FruitBatchController::class);
    Route::delete('batches/images/{image}', [App\Http\Controllers\Farmer\FruitBatchController::class, 'deleteImage'])->name('batches.images.delete');
});

// Buyer routes
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [BuyerDashboardController::class, 'index'])->name('dashboard');
    
    // Product browsing
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';