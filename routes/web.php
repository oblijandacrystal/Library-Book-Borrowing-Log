<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
Route::post('/books', [BookController::class, 'store'])->name('books.store');
Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');


Route::get('/books/{book}/borrow', [BorrowingController::class, 'create'])->name('borrowings.create');
Route::post('/books/{book}/borrow', [BorrowingController::class, 'store'])->name('borrowings.store');
Route::patch('/borrowings/{id}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');