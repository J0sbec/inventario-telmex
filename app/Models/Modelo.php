<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Modelo extends Model
{
    protected $fillable = [
        'nombre',
    ];

    public function registros(): HasMany
    {
        return $this->hasMany(Registro::class);
    }

}
