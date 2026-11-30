<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Créer une séance</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white shadow-sm rounded-lg p-6">

            @if ($errors->any())
                <ul class="mb-4 text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('seance.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label>Film</label><br>
                    <select name="id_film" class="border rounded p-1">
                        @foreach ($films as $film)
                            <option value="{{ $film->id_film }}" @selected(old('id_film') == $film->id_film)>{{ $film->titre }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Salle</label><br>
                    <select name="id_salle" class="border rounded p-1">
                        @foreach ($salles as $salle)
                            <option value="{{ $salle->id_salle }}" @selected(old('id_salle') == $salle->id_salle)>
                                Salle {{ $salle->numero_salle }} - {{ $salle->nom_salle }} ({{ $salle->places }} places)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- on envoie l'id_personne car c'est ce que stocke la table seances --}}
                <div>
                    <label>Ouvreur (hôtesse)</label><br>
                    <select name="id_personne_ouvreur" class="border rounded p-1">
                        @foreach ($ouvreurs as $employe)
                            <option value="{{ $employe->id_personne }}" @selected(old('id_personne_ouvreur') == $employe->id_personne)>
                                {{ $employe->personne->prenom }} {{ $employe->personne->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Technicien (projectionniste)</label><br>
                    <select name="id_personne_technicien" class="border rounded p-1">
                        @foreach ($techniciens as $employe)
                            <option value="{{ $employe->id_personne }}" @selected(old('id_personne_technicien') == $employe->id_personne)>
                                {{ $employe->personne->prenom }} {{ $employe->personne->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Ménage (agent d'entretien)</label><br>
                    <select name="id_personne_menage" class="border rounded p-1">
                        @foreach ($menages as $employe)
                            <option value="{{ $employe->id_personne }}" @selected(old('id_personne_menage') == $employe->id_personne)>
                                {{ $employe->personne->prenom }} {{ $employe->personne->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Début</label><br>
                    <input type="datetime-local" name="debut_seance" value="{{ old('debut_seance') }}" class="border rounded p-1">
                </div>

                <div>
                    <label>Fin</label><br>
                    <input type="datetime-local" name="fin_seance" value="{{ old('fin_seance') }}" class="border rounded p-1">
                </div>

                <button type="submit" class="bg-indigo-600 text-white rounded px-4 py-2">Créer la séance</button>
            </form>
        </div>
    </div>
</x-app-layout>
