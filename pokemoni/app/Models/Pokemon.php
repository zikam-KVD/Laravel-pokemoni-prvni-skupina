<?php

namespace App\Models;

use App\Casts\ObrazekCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class Pokemon extends Model
{
    //s jakou tabulkou pracuje
    protected $table = "pokemons";

    //private/public
    protected $fillable = ['name'];


    public function nextPokemon(): BelongsTo
    {
        return $this->belongsTo(
            Pokemon::class,
            'next_id',
            'id'
        );
    }

    public function prevPokemon(): BelongsTo
    {
        return $this->belongsTo(
            Pokemon::class,
            'previous_id',
            'id'
        );
    }

    public function casts(): array
    {
        return ["obrazek" => ObrazekCast::class];
    }
}
