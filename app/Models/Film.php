<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table(key: 'id_film')]
class Film extends Model
{
    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'id_genre');
    }

    public function distributeur(): BelongsTo
    {
        return $this->belongsTo(Distributeur::class, 'id_distributeur');
    }
}
