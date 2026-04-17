<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'telefono',
        'domicilio',
        'identificacion',
        'referencias_personales',
        'estado',
        'calificacion',
    ];

    protected $casts = [
        'referencias_personales' => 'array',
    ];

    public function prestamos(): HasMany
    {
        return $this->hasMany(Prestamo::class);
    }

    public function prestamosActivos(): HasMany
    {
        return $this->hasMany(Prestamo::class)->where('estado', 'activo');
    }
}
