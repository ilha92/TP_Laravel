<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fonction extends Model
{
    protected $table = 'fonctions';
    protected $primaryKey = 'id_fonction';
    public $timestamps = false;

    // Ids de la table fonctions utilisés pour les séances
    const PROJECTIONNISTE = 3;
    const HOTESSE = 4;
    const AGENT_ENTRETIEN = 6;

    public function employes()
    {
        return $this->hasMany(Employe::class, 'id_fonction');
    }
}
