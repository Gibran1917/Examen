<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cancion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'duracion_segundos',
        'activo',
        'cantante_id',
    ];

    public function cantante()
    {
        return $this->belongsTo(Cantante::class);
    }

    protected $table = 'canciones';
}