<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        // Traemos el préstamo con sus detalles para ver qué libros se prestaron
        return response()->json(Prestamo::with('detalles.libro')->get(), 200);
    }

    public function store(Request $request)
    {
        $prestamo = Prestamo::create($request->all());
        return response()->json($prestamo, 201);
    }

    public function show($id)
    {
        $prestamo = Prestamo::with('detalles.libro')->find($id);
        if (!$prestamo) return response()->json(['message' => 'Préstamo no encontrado'], 404);
        return response()->json($prestamo, 200);
    }

    public function update(Request $request, $id)
    {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['message' => 'No encontrado'], 404);
        $prestamo->update($request->all());
        return response()->json($prestamo, 200);
    }

    public function destroy($id)
    {
        Prestamo::destroy($id);
        return response()->json(['message' => 'Préstamo eliminado'], 200);
    }
}