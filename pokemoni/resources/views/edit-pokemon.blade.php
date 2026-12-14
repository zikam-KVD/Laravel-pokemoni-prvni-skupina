<x-app-layout>
    @if(isset($uspech))
        <p>{{ $uspech }}</p>
    @endif
    
    @livewire('update-pokemon', [$id]);
</x-app-layout>