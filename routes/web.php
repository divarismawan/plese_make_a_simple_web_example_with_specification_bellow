<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\BookController;
Route::get('/', [BookController::class, 'index']);
Route::get('/books/rate', [BookController::class, 'showRateForm']);
Route::post('/books/rate', [BookController::class, 'storeRate']);
Route::get('/books/by-author/{author}', [BookController::class, 'getBooksByAuthor']);

use App\Http\Controllers\AuthorController;
Route::get('/top-authors', [AuthorController::class, 'getTopAuthor']);
