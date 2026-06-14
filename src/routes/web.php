<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProductController;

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

/* 一覧表示 */
Route::get('/products', [IndexController::class, 'index'])->name('index');

/* 商品詳細 */
Route::get('/products/detail/{productId}', [ProductController::class, 'detail'])->name('detail');

/* 更新 */
Route::put('/products/{productId}/update', [ProductController::class, 'update'])->name('update');

/* 商品登録 */
Route::get('/products/register', [RegisterController::class, 'register'])->name('register');
Route::post('/products', [RegisterController::class, 'store'])->name('store');

/* 商品検索 */
Route::get('/products/search', [IndexController::class, 'search'])->name('search');

/* 削除 */
Route::delete('/products/{productId}/delete', [ProductController::class, 'destroy'])->name('destroy');