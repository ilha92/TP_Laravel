<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(key: 'id_distributeur')]
class Distributeur extends Model
{
    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'id_distributeur');
    }
}
