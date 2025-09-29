<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cantante extends Model
{
    use HasFactory;

    protected $table = 'cantantes';

    protected $fillable = [
        'nombre_artistico',
        'fecha_de_nacimiento',
        'activo',
    ];

    public function canciones()
    {
        return $this->hasMany(Cancion::class);
    }
}
