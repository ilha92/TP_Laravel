<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Liste des séances</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <a href="{{ route('seance.create') }}" class="inline-block mb-4 bg-indigo-600 text-white rounded px-4 py-2">+ Créer une séance</a>

            @if (session('status'))
                <p class="mb-4 text-green-600">{{ session('status') }}</p>
            @endif

            @if ($seances->isEmpty())
                <p>Aucune séance pour le moment.</p>
            @else
                <table class="w-full text-left">
                    <tr>
                        <th>Film</th>
                        <th>Salle</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Ouvreur</th>
                        <th>Technicien</th>
                        <th>Ménage</th>
                    </tr>
                    @foreach ($seances as $seance)
                        <tr class="border-t">
                            <td><a href="{{ route('film', $seance->id_film) }}" class="text-indigo-600 hover:underline">{{ $seance->film->titre }}</a></td>
                            <td>{{ $seance->salle->nom_salle }}</td>
                            <td>{{ $seance->debut_seance }}</td>
                            <td>{{ $seance->fin_seance }}</td>
                            <td>{{ $seance->ouvreur->personne->prenom }} {{ $seance->ouvreur->personne->nom }}</td>
                            <td>{{ $seance->technicien->personne->prenom }} {{ $seance->technicien->personne->nom }}</td>
                            <td>{{ $seance->menage->personne->prenom }} {{ $seance->menage->personne->nom }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>
    </div>
</x-app-layout>
