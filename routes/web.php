<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Api\ProductControllerApi;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/home', [HomeController::class, 'index']);

Route::get('/', function () { //เมื่อกดLogout จะทำการ redirect มาที่หน้า ล็อคอินครับ
    return view('/auth/login');
});

Route::prefix('/cart')->group(function () {
    Route::get('/view', [CartController::class, 'viewCart']);
    Route::get('/add/{id}', [CartController::class, 'addToCart']);
    Route::get('/delete/{id}', [CartController::class, 'deleteCart']);
    Route::get('/update/{id}/{qty}', [CartController::class, 'updateCart']);
    Route::get('/checkout', [CartController::class, 'checkout']);
    Route::get('/complete', [CartController::class, 'complete']);
    Route::get('/finish',[CartController::class, 'finish_order']);
});
Route::prefix('/product')->group(function () {
    Route::get('/', [ProductController::class, 'index']);

    Route::get('/edit/{id?}', [ProductController::class, 'onEdit']);

    Route::post('/update/', [ProductController::class, 'onUpdate']);
    Route::post('/insert/', [ProductController::class, 'onInsert']);
    Route::get('/remove/{id}', [ProductController::class, 'onRemove']);
    Route::get('/add', [ProductController::class, 'getFormAdd']);
    // futures
    Route::post('/search', [ProductController::class, 'onSearch']);
});

Route::prefix('/category')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/search', [CategoryController::class, 'onSearch']);

    Route::get('/edit/{id?}', [CategoryController::class, 'onEdit']);
    Route::post('/update/', [CategoryController::class, 'onUpdate']);

    Route::get('/remove/{id}', [CategoryController::class, 'onRemove']);

    Route::get('/add', [CategoryController::class, 'getFormAdd']);
    Route::post('/insert/', [CategoryController::class, 'onInsert']);
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
