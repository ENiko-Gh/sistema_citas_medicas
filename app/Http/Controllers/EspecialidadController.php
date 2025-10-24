<?php

namespace App\Http\Controllers;

use App\Models\Especialidad;
use Illuminate\Http\Request;

class EspecialidadController extends Controller
{
    public function index()
    {
        $especialidades = Especialidad::all();
        return response()->json($especialidades);
    }

    public function store(Request $request)
    {
        $especialidad = Especialidad::create($request->all());
        return response()->json($especialidad, 201);
    }

    public function show($id)
    {
        $especialidad = Especialidad::find($id);
        return response()->json($especialidad);
    }

    public function update(Request $request, $id)
    {
        $especialidad = Especialidad::find($id);
        $especialidad->update($request->all());
        return response()->json($especialidad);
    }

    public function destroy($id)
    {
        Especialidad::destroy($id);
        return response()->json(['message' => 'Especialidad eliminada']);
    }
}