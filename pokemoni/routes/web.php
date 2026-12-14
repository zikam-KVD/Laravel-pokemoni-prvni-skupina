<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, "showIndex"]);

/** Přidání nové routy. */
Route::get(
    "/video-youtube", [PageController::class, "showVideo"]
)->name("odkaz-s-videm");

Route::get("/pokemons", [PageController::class, "showPokemons"])->name("ukazPokemony");
Route::get("/pokemon/{id}", [PageController::class, "showPokemon"])->name("ukazPokemona");

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::view("/pokemon/edit/{id}", "edit-pokemon")->name("edit-pokemona");
    Route::post(
        "/pokemon/edit/opravdu/{id}", 
        [
            PageController::class, 
            "editPokemon",
        ]
    )->name("uprav-pokemona");

});
