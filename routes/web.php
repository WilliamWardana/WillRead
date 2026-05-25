<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\AdminController;

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginCek'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [WebController::class, 'dashboard'])->name('index');
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');

    Route::get('/collection', [WebController::class, 'collection'])->name('collection');
    Route::post('/add-collection/{id}', [WebController::class, 'addCollection'])->name('addCollection');
    Route::delete('/collection/remove/{id}', [WebController::class, 'removeCollection'])->name('collection.remove');

    Route::get('/borrowing', [WebController::class, 'borrowing'])->name('borrowing.index');
    Route::get('/borrow/{id}', [WebController::class, 'borrowCreate'])->name('borrow.create');
    Route::post('/borrow/store', [WebController::class, 'borrowStore'])->name('borrow.store');
    Route::patch('/return-book/{id}', [WebController::class, 'returnBook'])->name('borrow.return');

    Route::get('/author/{id}', [WebController::class, 'authorBooks'])->name('author.books');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');

    Route::get('/books/create', [AdminController::class, 'adminCreateBook'])->name('admin.books.create');
    Route::post('/books/store', [AdminController::class, 'adminStoreBook'])->name('admin.books.store');
    Route::get('/books/edit/{id}', [AdminController::class, 'adminEditBook'])->name('admin.books.edit');
    Route::put('/books/update/{id}', [AdminController::class, 'adminUpdateBook'])->name('admin.books.update');
    Route::delete('/books/delete/{id}', [AdminController::class, 'adminDeleteBook'])->name('admin.books.delete');

    Route::get('/genres/create', [AdminController::class, 'adminCreateGenre'])->name('admin.genres.create');
    Route::post('/genres/store', [AdminController::class, 'adminStoreGenre'])->name('admin.genres.store');
    Route::put('/genres/update/{id}', [AdminController::class, 'adminUpdateGenre'])->name('admin.genres.update');
    Route::delete('/genres/delete/{id}', [AdminController::class, 'adminDeleteGenre'])->name('admin.genres.delete');

    Route::get('/authors', [AdminController::class, 'adminAuthors'])->name('admin.authors');
    Route::get('/authors/create', [AdminController::class, 'adminCreateAuthor'])->name('admin.authors.create');
    Route::post('/authors/store', [AdminController::class, 'adminStoreAuthor'])->name('admin.authors.store');
    Route::get('/authors/edit/{id}', [AdminController::class, 'adminEditAuthor'])->name('admin.authors.edit');
    Route::put('/authors/update/{id}', [AdminController::class, 'adminUpdateAuthor'])->name('admin.authors.update');
    Route::delete('/authors/delete/{id}', [AdminController::class, 'adminDeleteAuthor'])->name('admin.authors.delete');

    Route::get('/borrowings', [AdminController::class, 'adminBorrowings'])->name('admin.borrowings');
    Route::get('/borrowings/export', [AdminController::class, 'adminExportBorrowings'])->name('admin.borrowings.export');

    Route::get('/users', [AdminController::class, 'adminUsers'])->name('admin.users');
    Route::get('/users/export', [AdminController::class, 'adminExportUsers'])->name('admin.users.export');
    Route::get('/users/create', [AdminController::class, 'adminCreateUser'])->name('admin.users.create');
    Route::get('/users/create', [AdminController::class, 'adminCreateUser'])->name('admin.users.create');
    Route::post('/users/store', [AdminController::class, 'adminStoreUser'])->name('admin.users.store');
});
