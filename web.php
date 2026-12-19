<?php

use App\Http\Controllers\admin\BookController;
use Illuminate\Support\Facades\Route;

Route::get('books', [BookController::class, 'index'])->name('books.index');
Route::get('books/create', [BookController::class, 'create'])->name('books.create');
Route::post('books/store', [BookController::class, 'store'])->name('books.store');
Route::get('books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::put('books/{id}/update', [BookController::class, 'update'])->name('books.update');
Route::delete('books/{id}/delete', [BookController::class, 'destroy'])->name('books.destroy');