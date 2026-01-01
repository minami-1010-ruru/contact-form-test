<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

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
//お問い合わせフォーム
Route::get('/', [ContactController::class, 'index']);
Route::post('/confirm', [ContactController::class, 'confirm']);
Route::post('/thanks', [ContactController::class, 'store']);


Route::middleware('auth')->group(function () {
    // PG04: 管理画面一覧
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');

    // PG05,: 検索
    Route::get('/search', [AdminController::class, 'search']);

    Route::get('/reset', [AdminController::class, 'index']);

    // PG07: 削除（モーダル内から送信）
    Route::post('/delete', [AdminController::class, 'destroy']);

    // PG11: エクスポート
    Route::get('/export', [AdminController::class, 'export']);

    });


