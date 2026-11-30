<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Genre : {{ $genre->nom }}</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <p class="mb-2">{{ $genre->films->count() }} film(s) de ce genre :</p>
            <ul>
                @foreach ($genre->films as $film)
                    <li><a href="{{ route('film', $film->id_film) }}" class="text-indigo-600 hover:underline">{{ $film->titre }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
