<?php

use App\Http\Controllers\CinemaSearchController;
use App\Http\Controllers\MovieDetailsController;
use App\Http\Controllers\MovieSearchController;
use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/watchlist');

Route::get('/watchlist', [WatchlistController::class, 'index']);

Route::post('/watchlist', [WatchlistController::class, 'store'])
    ->name('watchlist.store');

Route::get('/watchlist/{item}/poster', [WatchlistController::class, 'poster'])
    ->whereNumber('item')
    ->name('watchlist.poster');

Route::patch('/watchlist/{item}/watched', [WatchlistController::class, 'markWatched'])
    ->whereNumber('item')
    ->name('watchlist.mark-watched');

Route::delete('/watchlist/{item}', [WatchlistController::class, 'destroy'])
    ->whereNumber('item')
    ->name('watchlist.destroy');

Route::get('/movies/search', [MovieSearchController::class, 'search'])
    ->name('movies.search');

Route::get('/movies/{movie}/details', [MovieDetailsController::class, 'show'])
    ->whereNumber('movie')
    ->name('movies.details');

Route::view('/cinemas', 'cinemas')
    ->name('cinemas.index');

Route::get('/cinemas/search', [CinemaSearchController::class, 'search'])
    ->name('cinemas.search');

Route::view('/credits', 'credits')
    ->name('credits.index');