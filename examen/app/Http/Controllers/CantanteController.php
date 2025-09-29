<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CantanteController extends Controller
{
    public function readall()
    {
        $cantantes = Cantante::all();
        return response()->json($cantantes);
    }
    
    public function create(Request $request)
    {
        $cantante = Cantante::create($request->all());
        return response()->json($cantante, 201);
    }

    public function update(Request $request, $id)
    {
        $cantante = Cantante::findOrFail($id);
        $cantante->update($request->all());
        return response()->json($cantante);
    }

    public function delete($id)
    {
        Cantante::destroy($id);
        return response()->json(null, 204);
    }

    public function readone($id)
    {
        $cantante = Cantante::findOrFail($id);
        return response()->json($cantante);
    }
}
