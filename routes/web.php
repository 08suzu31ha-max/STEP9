<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\LikeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sample', [SampleController::class, 'showSample']);

//一覧画面表示
Route::get('/index', [BlogController::class, 'index'])->name('index');

// マイページ表示
Route::get('/mypage', [BlogController::class, 'mypage'])->name('mypage')->middleware('auth');

//新規登録画面表示
Route::get('/create', [BlogController::class, 'create'])->name('create');
//新規登録処理
Route::post('/store', [BlogController::class, 'store'])->name('store');

//詳細画面表示
Route::get('/blog/{id}', [BlogController::class, 'show'])->name('detail');

// 更新画面表示
Route::get('/blog/{id}/edit', [BlogController::class, 'edit'])->name('edit');

// 更新処理
Route::put('/blog/{id}', [BlogController::class, 'update'])->name('update');

// 検索処理
Route::get('/search', [BlogController::class, 'search'])->name('search');

// 削除処理
Route::delete('/blog/{id}', [BlogController::class, 'destroy'])->name('destroy');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::post('/blogs/{blog}/like', [LikeController::class, 'likeBlog'])->middleware('auth');

Route::delete('/blogs/{blog}/like', [LikeController::class, 'unlikeBlog'])->middleware('auth');

// いいねを追加
Route::post('/blog/{blog}/like', [LikeController::class, 'likeBlog'])
    ->middleware('auth')
    ->name('blog.like');

// いいねを取り消す
Route::post('/blog/{blog}/unlike', [LikeController::class, 'unlikeBlog'])
    ->middleware('auth')
    ->name('blog.unlike');