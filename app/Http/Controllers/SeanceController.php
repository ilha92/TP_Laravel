<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\Film;
use App\Models\Fonction;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeanceController extends Controller
{
    public function index()
    {
        $seances = Seance::with([
            'film',
            'salle',
            'ouvreur.personne',
            'technicien.personne',
            'menage.personne',
        ])->orderBy('debut_seance')->get();

        return view('seances', ['seances' => $seances]);
    }

    public function create()
    {
        return view('seance_create', [
            'films' => Film::orderBy('titre')->get(),
            'salles' => Salle::orderBy('numero_salle')->get(),
            'ouvreurs' => Employe::with('personne')->where('id_fonction', Fonction::HOTESSE)->get(),
            'techniciens' => Employe::with('personne')->where('id_fonction', Fonction::PROJECTIONNISTE)->get(),
            'menages' => Employe::with('personne')->where('id_fonction', Fonction::AGENT_ENTRETIEN)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_film' => 'required|exists:films,id_film',
            'id_salle' => 'required|exists:salles,id_salle',
            // on vérifie aussi que l'employé a la bonne fonction
            'id_personne_ouvreur' => ['required', Rule::exists('employes', 'id_personne')->where('id_fonction', Fonction::HOTESSE)],
            'id_personne_technicien' => ['required', Rule::exists('employes', 'id_personne')->where('id_fonction', Fonction::PROJECTIONNISTE)],
            'id_personne_menage' => ['required', Rule::exists('employes', 'id_personne')->where('id_fonction', Fonction::AGENT_ENTRETIEN)],
            'debut_seance' => 'required|date',
            'fin_seance' => 'required|date|after:debut_seance',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'exists' => 'La valeur choisie pour :attribute est invalide.',
            'date' => 'Le champ :attribute doit être une date valide.',
            'fin_seance.after' => 'La fin de la séance doit être après le début.',
        ], [
            'id_film' => 'film',
            'id_salle' => 'salle',
            'id_personne_ouvreur' => 'ouvreur',
            'id_personne_technicien' => 'technicien',
            'id_personne_menage' => 'ménage',
            'debut_seance' => 'début',
            'fin_seance' => 'fin',
        ]);

        Seance::create($data);

        return redirect()->route('seances')->with('status', 'Séance créée !');
    }
}
