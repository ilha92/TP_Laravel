<?php

namespace App\Http\Controllers;

use App\Models\Distributeur;
use App\Models\Film;
use App\Models\Genre;

class CinemaController extends Controller
{
    public function films()
    {
        $films = Film::with('genre')->paginate(10);

        return view('films', ['films' => $films]);
    }

    public function film($id)
    {
        $film = Film::with(['genre', 'distributeur'])->findOrFail($id);

        return view('film', ['film' => $film]);
    }

    public function genres()
    {
        return view('genres', ['genres' => Genre::orderBy('nom')->get()]);
    }

    public function genre($id)
    {
        $genre = Genre::with('films')->findOrFail($id);

        return view('genre', ['genre' => $genre]);
    }

    public function distributeurs()
    {
        return view('distributeurs', ['distributeurs' => Distributeur::orderBy('nom')->get()]);
    }

    public function distributeur($id)
    {
        $distributeur = Distributeur::with('films')->findOrFail($id);

        return view('distributeur', ['distributeur' => $distributeur]);
    }
}
