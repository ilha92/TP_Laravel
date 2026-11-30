<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Liste des genres</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <ul>
                @foreach ($genres as $genre)
                    <li><a href="{{ route('genre', $genre->id_genre) }}" class="text-indigo-600 hover:underline">{{ $genre->nom }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
