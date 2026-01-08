<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// Auth
Route::get('/register',[AdminController::class,'showRegisterForm'])->name('register');
Route::post('/register',[AdminController::class,'register']);
Route::get('/login',[AdminController::class,'showLoginForm'])->name('login');
Route::post('/login',[AdminController::class,'login']);
Route::post('/logout',[AdminController::class,'logout'])->name('logout');

// Admin routes
Route::middleware(['auth','admin'])->group(function(){
    // Route::get('/admin/dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');

    // Users
    Route::get('/admin/users',[AdminController::class,'usersIndex'])->name('admin.users.index');
    Route::get('/admin/users/create',[AdminController::class,'usersCreate'])->name('admin.users.create');
    Route::post('/admin/users',[AdminController::class,'usersStore'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit',[AdminController::class,'usersEdit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}',[AdminController::class,'usersUpdate'])->name('admin.users.update');
    Route::delete('/admin/users/{user}',[AdminController::class,'usersDestroy'])->name('admin.users.destroy');

    // Posts
    Route::get('/admin/posts',[AdminController::class,'postsIndex'])->name('admin.posts.index');
    Route::get('/admin/posts/create',[AdminController::class,'postsCreate'])->name('admin.posts.create');
    Route::post('/admin/posts',[AdminController::class,'postsStore'])->name('admin.posts.store');
    Route::get('/admin/posts/{post}/edit',[AdminController::class,'postsEdit'])->name('admin.posts.edit');
    Route::put('/admin/posts/{post}',[AdminController::class,'postsUpdate'])->name('admin.posts.update');
    Route::delete('/admin/posts/{post}',[AdminController::class,'postsDestroy'])->name('admin.posts.destroy');
});

// User routes
Route::middleware(['auth','user'])->group(function(){
    Route::get('/dashboard',[UserController::class,'dashboard'])->name('user.dashboard');

    Route::get('/posts',[UserController::class,'postsIndex'])->name('posts.index');
    Route::get('/posts/create',[UserController::class,'postsCreate'])->name('posts.create');
    Route::post('/posts',[UserController::class,'postsStore'])->name('posts.store');
    Route::get('/posts/{post}/edit',[UserController::class,'postsEdit'])->name('posts.edit');
    Route::put('/posts/{post}',[UserController::class,'postsUpdate'])->name('posts.update');
    Route::delete('/posts/{post}',[UserController::class,'postsDestroy'])->name('posts.destroy');
});
