<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::view('login', 'login')->name('login');

// Public Routes
// Route::prefix('posts')->name('posts.')->controller(PostController::class)->group(function () {
//     Route::get('', 'index')->name('index');
//     Route::get('{post}', 'show')->name('show');
// });

Route::resources([
     'posts' => PostController::class,
]);


Route::fallback(function () {
    return view('page-404');
});
