<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request; 

class PageController extends Controller
{
    public function showIndex() {
        return view('welcome');
    }

    public function showVideo(): View
    {
        return View("youtube");
    }

    /**
     * Zobrazí všechny pokémony.
     */
    public function showPokemons()
    {
        $pokemons = Pokemon::all();
        //$poekons = Pokemon::where(podminka)->get();

        //return View("allPokemons", compact("pokemons"));
        return View("allPokemons", ["pokemons" => $pokemons]);
    }

    /**
     * Vratí detail jednoho konkrétního pokémona.
     */
    public function showPokemon(int $id)
    {
        $pokemon = Pokemon::findOrFail($id);
        /*
        if(null === $pokemon) {
            return abort(404);
        }
        */
        return view("pokemon", compact("pokemon"));
    }
}
