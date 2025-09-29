<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cantante;

class CantantesSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cantante::create([
            'nombre_artistico' => 'Juan Perez',
            'fecha_de_nacimiento' => '1990-05-15',
            'activo' => true,
        ]);

        Cantante::create([
            'nombre_artistico' => 'Maria Lopez',
            'fecha_de_nacimiento' => '1985-10-30',
            'activo' => false,
        ]);
        Cantante::create([
            'nombre_artistico' => 'Carlos Sanchez',
            'fecha_de_nacimiento' => '1992-07-22',
            'activo' => true,
        ]);
    }

}