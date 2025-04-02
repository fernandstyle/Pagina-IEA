<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class piso extends Model
{
    use HasFactory;
    protected $fillable = ['nombre_piso'];
    public function ambientes(){
        return $this->hasMany(Ambiente::class);
    }
    public function edificio(){
        return $this->belongsTo(Edificio::class);
    }
}
