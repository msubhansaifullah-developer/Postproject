<?php

use App\Livewire\Login;
use App\Livewire\Register;
use App\Livewire\Posts;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;

// Route::get('/', [PostController::class, 'allposts'])->name('allposts');
// Route::get('add/post', [PostController::class, 'index'])->name('addpost');
Route::post('store/post', [PostController::class, 'store'])->name('storepost');
Route::post('/comments/store/{id}', [CommentController::class, 'store'])->name('storecomment');
// Route::get('/register', function () {
//     return view('register');})->name('viewregister');
// Route::post('/register',[UserController::class, 'register'])->name('register');
// Route::get('/login', [UserController::class, 'viewLogin'])->name('login');
// Route::post('/login', [UserController::class, 'login'])->name('login.submit');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('auth')->post('/posts/{post}/like', [PostController::class, 'toggleLike'])
     ->name('posts.like.toggle');
    // like system
   Route::post('/posts/{postId}/like', [PostController::class, 'toggleLike']) ->name('posts.like')
     ->middleware('auth');

    //  livewire
    Route::get('register',Register::class)->name('register');
    Route::get('login',Login::class)->name('login');
    Route::get('/posts', [PostController::class, 'show'])->name('posts.show'); 
