<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, "showIndex"]);

/** Přidání nové routy. */
Route::get(
    "/video-youtube", [PageController::class, "showVideo"]
)->name("odkaz-s-videm");

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
