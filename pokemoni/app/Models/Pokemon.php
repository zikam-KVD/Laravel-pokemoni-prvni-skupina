<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    //s jakou tabulkou pracuje
    protected $table = "pokemons";

    //private/public
    protected $fillable = ['name'];
}
