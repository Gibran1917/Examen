<?php

namespace App\Http\Controllers;

use App\Models\Cancion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CancionController extends Controller
{
    public function readall()
    {
        $canciones = Cancion::with('cantante')->get();
        return response()->json($canciones);
    }
    
    public function create(Request $request)
    {
        $cancion = Cancion::create($request->all());
        $cancion->load('cantante');
        return response()->json($cancion, 201);
    }

    public function update(Request $request, $id)
    {
        $cancion = Cancion::findOrFail($id);
        $cancion->update($request->all());
        $cancion->load('cantante');
        return response()->json($cancion);
    }

    public function delete($id)
    {
        Cancion::destroy($id);
        return response()->json(null, 204);
    }

    public function readone($id)
    {
        $cancion = Cancion::with('cantante')->findOrFail($id);
        return response()->json($cancion);
    }
}
