<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('news.index');
})->name('news.index');

Route::get('/news/{id}', function ($id) {
    return view('news.show', ['id' => $id]);
})->name('news.show');
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
Route::get('/categories', [CategoryController::class, 'index']);