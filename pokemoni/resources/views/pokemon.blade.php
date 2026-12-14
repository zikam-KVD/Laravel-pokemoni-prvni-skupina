<x-guest-layout>
        <div class="main-wrapper">
            <img src="{{ $pokemon->obrazek }}" alt="{{ $pokemon->name }}">
            <p>Zobrazuji si detail pokémona: {{ $pokemon->name }}</p>      
            @if(null !== $pokemon->nextPokemon)
                <p>Další stupeň: 
                    <a href="{{ route('ukazPokemona', [$pokemon->nextPokemon->id]) }}">
                        {{ $pokemon->nextPokemon->name }}
                    </a>                    
                </p>
            @endif

            @if(null !== $pokemon->prevPokemon)
                <p>Předchozí stupeň: 
                    <a href="{{ route('ukazPokemona', [$pokemon->prevPokemon->id]) }}">
                        {{ $pokemon->prevPokemon->name }}
                    </a>                    
                </p>
            @endif

            @auth
                <a class="pokemon-admin" href="{{ route('edit-pokemona', [$pokemon->id]) }}">
                    EDITUJ
                </a>
            @endauth
        </div>
</x-guest-layout>