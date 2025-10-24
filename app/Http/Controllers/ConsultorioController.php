<?php

namespace App\Http\Controllers;

use App\Models\Consultorio;
use Illuminate\Http\Request;

class ConsultorioController extends Controller
{
    public function index()
    {
        $consultorios = Consultorio::with('doctor')->get();
        return response()->json($consultorios);
    }

    public function store(Request $request)
    {
        $consultorio = Consultorio::create($request->all());
        return response()->json($consultorio, 201);
    }

    public function show($id)
    {
        $consultorio = Consultorio::with('doctor')->find($id);
        return response()->json($consultorio);
    }

    public function update(Request $request, $id)
    {
        $consultorio = Consultorio::find($id);
        $consultorio->update($request->all());
        return response()->json($consultorio);
    }

    public function destroy($id)
    {
        Consultorio::destroy($id);
        return response()->json(['message' => 'Consultorio eliminado']);
    }
}