<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Distributeur - {{ $distributeur->nom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <b>{{$distributeur->nom}}</b><br>
                    Téléphone : {{ $distributeur->telephone }}<br>
                    <br>
                    @if (isset($distributeur->films))
                        Liste des films du distributeur :<br>
                        <ul>
                            @foreach ($distributeur->films as $film)
                            <li>- <a href="{{ route('film', $film) }}">{{ $film->titre }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
