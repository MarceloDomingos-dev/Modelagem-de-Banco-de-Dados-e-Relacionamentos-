<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Album extends Model
{
    protected $table = 'albums';

    protected $fillable = [
        'titulo',
        'ano_lancamento',
        'artista_id',
    ];

    protected function casts(): array
    {
        return [
            'ano_lancamento' => 'integer',
        ];
    }

    /**
     * Cada álbum pertence a um único artista.
     */
    public function artista(): BelongsTo
    {
        return $this->belongsTo(Artista::class, 'artista_id');
    }
}
