<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $table = 'employes';
    protected $primaryKey = 'id_employe';
    public $timestamps = false;

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'id_personne');
    }

    public function fonction()
    {
        return $this->belongsTo(Fonction::class, 'id_fonction');
    }

    public function seancesOuvreur()
    {
        return $this->hasMany(Seance::class, 'id_personne_ouvreur', 'id_personne');
    }

    public function seancesTechnicien()
    {
        return $this->hasMany(Seance::class, 'id_personne_technicien', 'id_personne');
    }

    public function seancesMenage()
    {
        return $this->hasMany(Seance::class, 'id_personne_menage', 'id_personne');
    }
}
