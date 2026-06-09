<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if(session()->has('user_id')) {
        return redirect()->route('dashboard')->with('success', 'You are already logged in.');
    }
    return view('login');
})->name('login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/movies', [MovieController::class, 'index'])->name('movies');
Route::get('/movies/create', [MovieController::class, 'create'])->name('movies.create');
Route::post('/movies/create', [MovieController::class, 'store'])->name('movies.store');
Route::get('/movies/edit/{id}', [MovieController::class, 'edit'])->name('movies.edit');
Route::post('/movies/edit/{id}', [MovieController::class, 'update'])->name('movies.update');
Route::delete('/movies/delete/{id}', [MovieController::class, 'destroy'])->name('movies.delete');

Route::get('/books', [BookController::class, 'index'])->name('books');
Route::get('/books/create', [BookController::class, 'create'])
    ->name('books.create');

Route::post('/books/store', [BookController::class, 'store'])
    ->name('books.store');

Route::get('/books/edit/{id}', [BookController::class, 'edit'])
    ->name('books.edit');

Route::post('/books/update/{id}', [BookController::class, 'update'])
    ->name('books.update');

Route::delete('/books/delete/{id}', [BookController::class, 'destroy'])
    ->name('books.delete');

Route::get('/myprofile/{id}',[ProfileController::class, 'index']);
Route::put('/myprofile/{id}', [ProfileController::class, 'update'])->name('profile.update');

Route::get('/mysettings', function () {
    return view('mysettings');
});

Route::get('/register', function () {
    return view('registration');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', function () {
    if(session()->has('user_id')) {
        return redirect()->route('dashboard')->with('success', 'You are already logged in.');
    }
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', function () {
    session()->forget('user_id');
    session()->flush();
    return redirect()->route('login')->with('success', 'Logged out successfully.');
})->name('logout');

Route::get('/logout', function () {
    session()->forget('user_id');
    session()->flush();
    return redirect()->route('login')->with('success', 'Logged out successfully.');
})->name('logout');

Route::get('/author', [AuthorController::class, 'index'])->name('author');
Route::get('/author/create', [AuthorController::class, 'create'])->name('author.create');
Route::post('/author/create', [AuthorController::class, 'store'])->name('author.store');
Route::get('/author/edit/{id}', [AuthorController::class, 'edit'])->name('author.edit');
Route::post('/author/edit/{id}', [AuthorController::class, 'update'])->name('author.update');
Route::delete('/author/delete/{id}', [AuthorController::class, 'destroy'])->name('author.delete');
