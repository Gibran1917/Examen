<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cantante;
use App\Models\Cancion;

class CancionesSeeder extends Seeder
{
   use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cancion::create([
            'nombre' => 'Billie_Jean',
            'duracion_segundos' => 210,
            'activo' => true,
            'cantante_id' => Cantante::where('nombre_artistico', 'Juan Perez')->first()->id,
        ]);

        Cancion::create([
            'nombre' => 'Bohemian Rhapsody',
            'duracion_segundos' => 180,
            'activo' => true,
            'cantante_id' => Cantante::where('nombre_artistico', 'Maria Lopez')->first()->id,
        ]);

        Cancion::create([
            'nombre' => 'Back in Black',
            'duracion_segundos' => 240,
            'activo' => true,
            'cantante_id' => Cantante::where('nombre_artistico', 'Carlos Sanchez')->first()->id,
        ]);
    }
}
