<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artista extends Model
{
    protected $table = 'artistas';

    protected $fillable = [
        'nome',
        'genero_musical',
    ];

    /**
     * Um artista pode possuir vários álbuns.
     */
    public function albums(): HasMany
    {
        return $this->hasMany(Album::class, 'artista_id');
    }
}
