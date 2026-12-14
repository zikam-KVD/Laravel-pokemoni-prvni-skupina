<div class="main-wrapper bg-white p-6">
    <form action="{{ route('uprav-pokemona', [$id]) }}" method="POST">
        <div>
            <x-label value="Název" for="name" />
            <x-input name="name" wire:model="name" />
            <x-input-error for="name" />
        </div>
        <div>
            <x-label value="Předchozí" for="previous" />    
            <select name="previousId" wire:model="previousId" id="previous">
                <option value="null">-</option>
                @foreach($pokemons as $pokemon) 
                <option value="{{ $pokemon->id }}">
                    {{ $pokemon->name }}
                </option>
                @endforeach
            </select>
            <x-input-error for="previous" />
        </div>
        <div>
            <x-label value="Následující" for="next" />    
            <select name="nextId" wire:model="nextId" id="next">
                <option value="null">-</option>
                @foreach($pokemons as $pokemon) 
                <option value="{{ $pokemon->id }}">
                    {{ $pokemon->name }}
                </option>
                @endforeach
            </select>
            <x-input-error for="next" />
        </div>
        <div>
            <x-button>
                UPRAV
            </x-button>
        </div>
    </form>    
</div>
