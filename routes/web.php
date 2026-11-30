<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// ユーザー登録画面の表示
Route::get('/register', [UserController::class, 'create'])->name('register.create');
// ユーザー登録処理
Route::post('/register', [UserController::class, 'store'])->name('register.store');
// 登録完了画面
Route::get('/register_success', function () {
    return view('register_success');
})->name('register.success');

Route::get('/', function () {
    return view('welcome');
});
