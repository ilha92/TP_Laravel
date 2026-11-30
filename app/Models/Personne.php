<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personne extends Model
{
    protected $table = 'personnes';
    protected $primaryKey = 'id_personne';
    public $timestamps = false;

    // Une personne peut être un employé
    public function employe()
    {
        return $this->hasOne(Employe::class, 'id_personne');
    }
}
