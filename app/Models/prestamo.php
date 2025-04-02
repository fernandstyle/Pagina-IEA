<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class prestamo extends Model
{
    protected $fillable = ['usuario_id', 'equipo_id', 'fecha_inicio', 'fecha_fin', 'estado','observaciones','observaciones_finales'];

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}
