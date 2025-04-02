<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'placa',
        'nombre',
        'ambiente_id',
        'descripcion',
        'codigo_anterior',
        'placa_anterior',
        'estado_id',
        'situacion_id',  // Nuevo campo
        'encargado_id',  // Nuevo campo
    ];

    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }

    public function imagenes()
    {
        return $this->hasMany(Imagen::class);
    }

    public function situacion()
    {
        return $this->belongsTo(Situacion::class);
    }

    public function encargado()
    {
        return $this->belongsTo(User::class, 'encargado_id');
    }
}
