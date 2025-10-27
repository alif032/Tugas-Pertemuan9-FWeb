<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('master-data.product-master.create-product');
})->middleware(['auth', 'verified', 'rolecheck:admin'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/product', [ProductController::class, 'index'])->name('product-index');
Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');
Route::post('/product', [ProductController::class, 'store'])->name('product-store');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product-detail');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product-edit');
Route::put('/product/{id}', [ProductController::class, 'update'])->name('product-update');
Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product-destroy');

//  sudah ada di atas, jadi cukup 1 saja (biar tidak bentrok)
Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');
Route::post('/product', [ProductController::class, 'store'])->name('product-store');

Route::get('/hello', function () {
    return 'Hello, World!';
});

Route::get('/user/{id}', function ($id) {
    return 'User ID: ' . $id;
});

Route::get('/user/{name?}', function ($name = 'Guest') {
    return 'Hello: ' . $name;
});

//  Route ini duplikat dengan route profile di atas, bisa bikin bentrok
// Route::get('/profile', function () {
//     return 'This is the profile page.';
// })->name('profile');

Route::get('/redirect to profile', function () {
    return redirect()->route('profile');
});

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    });

    Route::get('/profile', function () {
        return 'Admin Profile';
    });
});

//  Route ini menyebabkan error karena "Welcome to Dashboard" bukan nama view valid
// Route::get('/dashboard', function () {
//     return view('Welcome to Dashboard');
// })->middleware('auth');

Route::resource('posts', PostController::class);

require __DIR__ . '/auth.php';
