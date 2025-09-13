<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\SalesOrdersController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('report', function () {
    return Inertia::render('Report');
})->middleware(['auth', 'verified'])->name('report');

Route::get('/sales-orders', [SalesOrdersController::class, 'getSalesOrders']);


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';