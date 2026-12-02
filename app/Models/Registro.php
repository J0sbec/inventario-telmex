<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registro extends Model
{
    protected $fillable = [
        'articulo',
        'id_marca',
        'id_modelo',
        'num_serie',
        'id_estado',
        'id_location',
        'cantidad',
        'observaciones'
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_location');
    }

    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class, 'id_modelo');
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'id_estado');
    }

    public function prestamos(): HasMany
{
    return $this->hasMany(Prestamo::class, 'id_articulo');
}
}
