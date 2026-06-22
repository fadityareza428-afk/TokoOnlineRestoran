<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MenuItemController;

Route::get('/', function () {
    return view('warung-makan');
});

Route::get('/warung-makan-mba-neni', function () {
    return view('warung-makan');
});

Route::get('/order', function () {
    return view('order');
});

Route::get('/booking', function () {
    return view('booking');
});

Route::get('/menu/available/ids', [MenuItemController::class, 'availableIds']);
Route::get('/menu/{menuItem}', [MenuItemController::class, 'show'])->name('menu.show');

Route::post('/checkout', [CheckoutController::class, 'store']);

Route::middleware(\App\Http\Middleware\AdminBasicAuth::class)->group(function () {
    Route::get('/admin/orders', [CheckoutController::class, 'index'])->name('admin.orders.index');
    Route::delete('/admin/orders/{order}', [CheckoutController::class, 'destroy'])->name('admin.orders.destroy');
    Route::get('/admin/menu', [MenuItemController::class, 'index'])->name('admin.menu.index');
    Route::get('/admin/menu/availability', [MenuItemController::class, 'availability'])->name('admin.menu.availability');
    Route::post('/admin/menu', [MenuItemController::class, 'store'])->name('admin.menu.store');
    Route::get('/admin/menu/{menuItem}/edit', [MenuItemController::class, 'edit'])->name('admin.menu.edit');
    Route::put('/admin/menu/{menuItem}', [MenuItemController::class, 'update'])->name('admin.menu.update');
    Route::delete('/admin/menu/{menuItem}', [MenuItemController::class, 'destroy'])->name('admin.menu.destroy');
    Route::put('/admin/menu/{menuItem}/toggle', [MenuItemController::class, 'toggleAvailability'])->name('admin.menu.toggle');
});


