<?php

use App\Http\Controllers\api\PostController;
use App\Http\Controllers\api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::post('/posts', [PostController::class, 'index'])->name('posts.index');
Route::post('/posts/{id}', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/create',[PostController::class,'store'])->name('posts.store');
Route::get('/users/{id}/posts', [UserController::class, 'show'])->name('users.show');