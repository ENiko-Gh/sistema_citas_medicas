<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with(['paciente', 'doctor'])->get();
        return response()->json($citas);
    }

    public function store(Request $request)
    {
        $cita = Cita::create($request->all());
        return response()->json($cita, 201);
    }

    public function show($id)
    {
        $cita = Cita::with(['paciente', 'doctor'])->find($id);
        return response()->json($cita);
    }

    public function update(Request $request, $id)
    {
        $cita = Cita::find($id);
        $cita->update($request->all());
        return response()->json($cita);
    }

    public function destroy($id)
    {
        Cita::destroy($id);
        return response()->json(['message' => 'Cita eliminada']);
    }

    public function porPaciente($paciente_id)
    {
        $citas = Cita::with(['paciente', 'doctor'])
                    ->where('paciente_id', $paciente_id)
                    ->get();
        return response()->json($citas);
    }

    public function porDoctor($doctor_id)
    {
        $citas = Cita::with(['paciente', 'doctor'])
                    ->where('doctor_id', $doctor_id)
                    ->get();
        return response()->json($citas);
    }
}