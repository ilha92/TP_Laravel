<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Liste des distributeurs</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <ul>
                @foreach ($distributeurs as $distributeur)
                    <li><a href="{{ route('distributeur', $distributeur->id_distributeur) }}" class="text-indigo-600 hover:underline">{{ $distributeur->nom }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
