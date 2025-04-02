<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class edificio extends Model
{
    use HasFactory;
    protected $fillable = ['nombre_edificio'];

    public function pisos(){
        return $this->hasMany(Piso::class);
    }
    public function predio(){
        return $this->belongsTo(Predio::class);
    }
}
