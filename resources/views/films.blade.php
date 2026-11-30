<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Liste des films</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <ul>
                @foreach ($films as $film)
                    <li>
                        <a href="{{ route('film', $film->id_film) }}" class="text-indigo-600 hover:underline">{{ $film->titre }}</a>
                        @if ($film->genre)
                            (<a href="{{ route('genre', $film->id_genre) }}" class="hover:underline">{{ $film->genre->nom }}</a>)
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="mt-6">{{ $films->links() }}</div>
        </div>
    </div>
</x-app-layout>
