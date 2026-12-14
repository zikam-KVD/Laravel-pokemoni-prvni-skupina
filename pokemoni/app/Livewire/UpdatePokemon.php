<?php

namespace App\Livewire;

use App\Models\Pokemon;
use Livewire\Component;

class UpdatePokemon extends Component
{
    public int $id;

    public string $name;
    public ?int $previousId;        //?int => může být null i int
    public ?int $nextId;

    public function mount(int $id) 
    {
        $pokemonfromDB = Pokemon::find($id);

        if($pokemonfromDB === null) {
            abort(404);
        }

        $this->id = $id;
        $this->name = $pokemonfromDB->name;
        $this->previousId = $pokemonfromDB->previous_id;
        $this->nextId = $pokemonfromDB->next_id;
    }

    public function render()
    {
        $pokemons = Pokemon::all();

        return view(
            'livewire.update-pokemon', 
            compact("pokemons")
        );
    }
}
