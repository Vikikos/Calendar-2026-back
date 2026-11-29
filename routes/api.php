<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PlatformController;

Route::post('/signup', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/movies', [MovieController::class, 'index']);
Route::get('/movies/{movie}', [MovieController::class, 'show']);

Route::get('/platforms', [PlatformController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/calendar-movies', [MovieController::class, 'calendarMovies']);

    Route::get('/movies/user/{movie}', [MovieController::class, 'detailMovieUser']);

    Route::post('/movies/{movie}/toggle-watched', [MovieController::class, 'toggleWatched']);
    // Route::get('/my-movies', [MovieController::class, 'userMovies']);
});
