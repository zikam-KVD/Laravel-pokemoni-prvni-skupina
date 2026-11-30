<x-guest-layout>
    <div class="main-wrapper">
        <div class="grid">
            @if($pokemons->count() == 0 )
                <p>Litujeme, nemáme v DB žádné pokémony.</p>
            @else
                @foreach($pokemons as $pokemon)
                    <a href="{{ route('ukazPokemona', [$pokemon->id]) }}">
                        <div>
                            <strong>{{ $pokemon->name }}</strong>
                            <img src="{{ asset('img/' . $pokemon->id . '.jpg') }}" alt="{{ $pokemon->name }}">
                        </div>    
                    </a>                
                @endforeach
            @endif
        </div>
    </div>
</x-guest-layout>