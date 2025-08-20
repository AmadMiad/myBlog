<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

Route::get('/dashboard', function () {
    // Get the logged-in user's posts and pass them to the view
    $posts = Auth::user()->posts()->latest()->get();

    return view('dashboard', [
        'posts' => $posts
    ]);
})->middleware('auth')->name('dashboard');

Route::get('/posts/create', [PostController::class, 'create'])->middleware('auth');
Route::post('/posts', [PostController::class, 'store']);

Route::get('/posts', [PostController::class, 'index'])->middleware('auth');

Route::get('/posts/{pist}', [PostController::class, 'show'])->middleware('auth');

