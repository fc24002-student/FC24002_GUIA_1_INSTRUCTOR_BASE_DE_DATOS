<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
public function index()
    {
        return response()->json(Libro::with('categoria')->get(), 200);
    }

    public function store(Request $request)
    {
        $libro = Libro::create($request->all());
        return response()->json($libro, 201);
    }

    public function show($id)
    {
        $libro = Libro::with('categoria')->find($id);
        if (!$libro) return response()->json(['message' => 'Libro no encontrado'], 404);
        return response()->json($libro, 200);
    }

    public function update(Request $request, $id)
    {
        $libro = Libro::find($id);
        if (!$libro) {
        return response()->json(['message' => 'Libro no encontrado'], 404);
    }
        $libro->update($request->all());
        return response()->json($libro, 200);
    }

    public function destroy($id)
    {
        Libro::destroy($id);
        return response()->json(['message' => 'Libro eliminado'], 200);
    }
}
