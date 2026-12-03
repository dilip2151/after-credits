<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CinemaSearchController;
use App\Http\Controllers\MovieDetailsController;
use App\Http\Controllers\MovieSearchController;
use App\Http\Controllers\MovieWatchProvidersController;
use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/watchlist');

// Account pages are available when signed out.
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1,register');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1,login');
});

// Personal watchlists require a signed-in account.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/watchlist', [WatchlistController::class, 'index'])
        ->name('watchlist.index');

    Route::post('/watchlist', [WatchlistController::class, 'store'])
        ->middleware('throttle:30,1,watchlist-add')
        ->name('watchlist.store');

    Route::get('/watchlist/{item}/poster', [WatchlistController::class, 'poster'])
        ->whereNumber('item')
        ->middleware('throttle:120,1,movie-posters')
        ->name('watchlist.poster');

    Route::patch('/watchlist/{item}/watched', [WatchlistController::class, 'markWatched'])
        ->whereNumber('item')
        ->middleware('throttle:30,1,watchlist-watched')
        ->name('watchlist.mark-watched');

    Route::delete('/watchlist/{item}', [WatchlistController::class, 'destroy'])
        ->whereNumber('item')
        ->middleware('throttle:30,1,watchlist-remove')
        ->name('watchlist.destroy');
});

// Film information and cinema searches.
Route::get('/movies/search', [MovieSearchController::class, 'search'])
    ->middleware('throttle:60,1,movie-search')
    ->name('movies.search');

Route::get('/movies/{movie}/details', [MovieDetailsController::class, 'show'])
    ->whereNumber('movie')
    ->middleware('throttle:30,1,movie-details')
    ->name('movies.details');

Route::get('/movies/{movie}/watch-providers', [MovieWatchProvidersController::class, 'show'])
    ->whereNumber('movie')
    ->middleware('throttle:30,1,movie-providers')
    ->name('movies.watch-providers');

Route::view('/cinemas', 'cinemas')
    ->name('cinemas.index');

Route::get('/cinemas/search', [CinemaSearchController::class, 'search'])
    ->middleware('throttle:20,1,cinema-search')
    ->name('cinemas.search');

Route::view('/credits', 'credits')
    ->name('credits.index');