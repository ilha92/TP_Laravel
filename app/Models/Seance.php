<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $table = 'seances';
    public $timestamps = false;

    protected $fillable = [
        'id_film',
        'id_salle',
        'id_personne_ouvreur',
        'id_personne_technicien',
        'id_personne_menage',
        'debut_seance',
        'fin_seance',
    ];

    public function film()
    {
        return $this->belongsTo(Film::class, 'id_film');
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class, 'id_salle');
    }

    // Les 3 rôles pointent vers Employe en passant par id_personne
    public function ouvreur()
    {
        return $this->belongsTo(Employe::class, 'id_personne_ouvreur', 'id_personne');
    }

    public function technicien()
    {
        return $this->belongsTo(Employe::class, 'id_personne_technicien', 'id_personne');
    }

    public function menage()
    {
        return $this->belongsTo(Employe::class, 'id_personne_menage', 'id_personne');
    }
}
