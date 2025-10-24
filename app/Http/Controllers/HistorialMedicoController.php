<?php

namespace App\Http\Controllers;

use App\Models\HistorialMedico;
use Illuminate\Http\Request;

class HistorialMedicoController extends Controller
{
    public function index()
    {
        $historiales = HistorialMedico::with('paciente')->get();
        return response()->json($historiales);
    }

    public function store(Request $request)
    {
        $historial = HistorialMedico::create($request->all());
        return response()->json($historial, 201);
    }

    public function show($id)
    {
        $historial = HistorialMedico::with('paciente')->find($id);
        return response()->json($historial);
    }

    public function update(Request $request, $id)
    {
        $historial = HistorialMedico::find($id);
        $historial->update($request->all());
        return response()->json($historial);
    }

    public function destroy($id)
    {
        HistorialMedico::destroy($id);
        return response()->json(['message' => 'Historial médico eliminado']);
    }
}