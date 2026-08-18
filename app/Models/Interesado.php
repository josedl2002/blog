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
    ];

    protected $casts = [
        'representa_empresa' => 'boolean',
    ];
}
