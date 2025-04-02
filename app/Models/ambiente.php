<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ambiente extends Model
{
    use HasFactory;
    protected $fillable = ['nombre_ambiente'];

    public function equipos(){
        return $this->hasMany(Equipo::class);
    }
    public function piso(){
        return $this->belongsTo(Piso::class);
    }
}
