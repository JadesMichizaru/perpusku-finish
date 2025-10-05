<?php

use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\FinesController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\OrdersItemsController;

Route::post('register', RegisterController::class)->name('register');
Route::post('login', LoginController::class)->name('login');

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('users/me', [UserController::class, 'me']);
    Route::apiResource('users', UserController::class);
    Route::get('books/show10', [BooksController::class, 'show10']);
    Route::apiResource('books', BooksController::class);
    Route::apiResource('categories', CategoriesController::class);
    Route::apiResource('order', OrdersController::class);
    Route::apiResource('orderItem', OrdersItemsController::class);
    Route::apiResource('fine', FinesController::class);
    Route::post('fine/generate-overdue', [FinesController::class, 'generateOverdue']);
    Route::post('fine/{id}/paid', [FinesController::class, 'paid']);
});