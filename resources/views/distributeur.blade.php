<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Distributeur : {{ $distributeur->nom }}</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <p>Téléphone : {{ $distributeur->telephone }}</p>

            <p class="mt-4 mb-2">{{ $distributeur->films->count() }} film(s) distribué(s) :</p>
            <ul>
                @foreach ($distributeur->films as $film)
                    <li><a href="{{ route('film', $film->id_film) }}" class="text-indigo-600 hover:underline">{{ $film->titre }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
