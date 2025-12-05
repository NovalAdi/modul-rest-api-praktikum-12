<?php

use App\Http\Controllers\Api\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('books', [BookController::class, 'index']);
Route::get('books/search', [BookController::class, 'search']);
Route::get('books/filter/year', [BookController::class, 'filterByYear']);
Route::get('books/filter', [BookController::class, 'filterByPublisherAndAuthor']);
Route::get('books/range', [BookController::class, 'filterRangeYear']);
Route::get('books/sort', [BookController::class, 'filterSortYear']);
Route::get('books/range', [BookController::class, 'filterByRange']);
Route::get('books/sort', [BookController::class, 'sortByYear']);
