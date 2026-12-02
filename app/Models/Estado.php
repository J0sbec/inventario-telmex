<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{

  public $timestamps = false;

  protected $fillable = [
    'nombre'
  ];

  public function registros(): HasMany
  {
    return $this->hasMany(Registro::class);
  }
}
