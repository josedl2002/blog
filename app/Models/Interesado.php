<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interesado extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'representa_empresa',
        'nombres_empresa',
        'leido',
        'leido_at',
    ];

    protected $casts = [
        'representa_empresa' => 'boolean',
        'leido' => 'boolean',
        'leido_at' => 'datetime',
    ];

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }

    public function getEstadoLeidoAttribute(): string
    {
        return $this->leido ? 'Leído' : 'No leído';
    }
}
