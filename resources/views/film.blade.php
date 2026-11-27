<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Film - {{$film->titre}}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <b>{{$film->titre}}</b><br>
                    durée : {{$film->duree_minutes}} minutes<br>
                    @if (isset($film->genre))
                        genre : <a href="{{ route('genre', $film->id_genre) }}">
                            {{$film->genre->nom}}
                        </a><br>
                    @endif
                    @if (isset($film->distributeur))
                        distributeur :
                        <a href="{{ route('distributeur', $film->id_distributeur) }}">
                            {{$film->distributeur->nom}}
                        </a><br>
                    @endif
                    réalisé en {{$film->annee_production}}<br>
                    à l'affiche du {{$film->date_debut_affiche}} au
                    {{$film->date_fin_affiche}}<br><br>
                    {{$film->resum}}
                    <br>
                    <br>
                    @if (isset($film->genre))
                        Liste des films du meme genre :<br>
                        <ul>
                            @foreach ($film->genre->films as $film)
                            <li>- <a href="{{ route('film', $film) }}">{{ $film->titre }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
