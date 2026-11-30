<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    protected $table = 'salles';
    protected $primaryKey = 'id_salle';
    public $timestamps = false;

    public function seances()
    {
        return $this->hasMany(Seance::class, 'id_salle');
    }
}
