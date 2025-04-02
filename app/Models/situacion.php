<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class situacion extends Model
{
    use HasFactory;
    protected $table = 'situaciones';
    protected $fillable = ['nombre'];

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}