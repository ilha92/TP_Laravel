<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $film->titre }}</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6 space-y-1">
            <p>Durée : {{ $film->duree_minutes }} minutes</p>

            @if ($film->genre)
                <p>Genre : <a href="{{ route('genre', $film->id_genre) }}" class="text-indigo-600 hover:underline">{{ $film->genre->nom }}</a></p>
            @endif

            @if ($film->distributeur)
                <p>Distributeur : <a href="{{ route('distributeur', $film->id_distributeur) }}" class="text-indigo-600 hover:underline">{{ $film->distributeur->nom }}</a></p>
            @endif

            <p>Année de production : {{ $film->annee_production }}</p>
            <p>À l'affiche du {{ $film->date_debut_affiche }} au {{ $film->date_fin_affiche }}</p>

            <p class="pt-4">{{ $film->resum }}</p>
        </div>
    </div>
</x-app-layout>
