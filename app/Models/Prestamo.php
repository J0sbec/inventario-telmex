<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestamo extends Model
{
    protected $fillable = [
        'id_articulo',
        'persona_a_prestar',
        'fecha_devolucion'
    ];

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(Registro::class, 'id_articulo');
    }
}
