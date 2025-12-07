<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes
Route::prefix('v1')->group(function () {
    // Posts
    Route::get('posts', [App\Http\Controllers\Api\PostController::class, 'index']);
    Route::get('posts/latest', [App\Http\Controllers\Api\PostController::class, 'latest']);
    Route::get('posts/{slug}', [App\Http\Controllers\Api\PostController::class, 'show']);

    // Categories
    Route::get('categories', [App\Http\Controllers\Api\CategoryController::class, 'index']);

    // Books
    Route::get('books', [App\Http\Controllers\Api\BookController::class, 'index']);
    Route::get('books/featured', [App\Http\Controllers\Api\BookController::class, 'featured']);

    // Contact
    Route::post('contact', [App\Http\Controllers\Api\ContactController::class, 'store']);
});
