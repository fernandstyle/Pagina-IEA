<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class predio extends Model
{
    use HasFactory;
    protected $fillable = ['nombre_predio'];
    public function edificios(){
        return $this->hasMany(Edificio::class);
    }
}
