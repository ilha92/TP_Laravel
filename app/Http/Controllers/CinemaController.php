<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use App\Models\Genre;
use App\Models\Distributeur;

class CinemaController extends Controller
{
    function films()
    {
        //$films = Film::paginate(10);

        // LAZY LOADING
        //$films = Film::all();
        // EAGER LAODING
        $films = Film::with('genre')->paginate(10);



        return view('films', ['films'=>$films]);
    }

    function film(Request $request)
    {
        $film = Film::FindOrFail($request->id);
        return view('film', ['film'=>$film]);
    }

    function genres()
    {
        $genres = Genre::all();
        return view('genres', ['genres'=>$genres]);
    }

    function genre(Request $request)
    {
        $genre = Genre::FindOrFail($request->id);
        return view('genre', ['genre'=>$genre]);
    }

    function distributeurs()
    {
        $distributeurs = Distributeur::all();
        return view('distributeurs', ['distributeurs'=>$distributeurs]);
    }

    function distributeur(Request $request)
    {
        $distributeur = Distributeur::FindOrFail($request->id);
        return view('distributeur', ['distributeur'=>$distributeur]);
    }

}
