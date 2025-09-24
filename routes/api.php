<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\OAtuhController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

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

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/items', [ItemController::class, 'getItems']);
Route::get('/items/{id}', [ItemController::class, 'getItem']);
Route::get('/items/{id}/reviews', [ReviewController::class, 'getReviews']);
Route::get('/search', [ItemController::class, 'search']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/items', [ItemController::class, 'addItem']);
    Route::post('/items/{id}/reviews', [ReviewController::class, 'addReview']);
    Route::patch('/items/{id}/reviews', [ReviewController::class, 'updateReview']);
    Route::delete('/items/{id}/reviews', [ReviewController::class, 'deleteReview']);
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/items/pending', [ItemController::class, 'getPendingItems']);
        Route::put('/items/{id}/approve', [ItemController::class, 'approveItem']);
        Route::put('/items/{id}/reject', [ItemController::class, 'rejectItem']);
        Route::delete('/items/{id}', [ItemController::class, 'deleteItem']);
    });
});


Route::get('/oauth/urls', [OAtuhController::class, 'getAuthUrls']);
Route::get('/oauth/{provider}', [OAtuhController::class, 'redirectToProvider']);
Route::get('/oauth/{provider}/callback', [OAtuhController::class, 'handleProviderCallBack']);


Route::get('login/yandex', [OAtuhController::class, 'yandex'])->name('yandex');
Route::get('login/yandex/redirect', [OAtuhController::class, 'yandexRedirect'])->name('yandexRedirect');
