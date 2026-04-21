<?php

namespace App\Http\Controllers;

use App\Models\DetallePrestamo;
use Illuminate\Http\Request;

class DetallePrestamoController extends Controller
{
    public function index() {
        return response()->json(DetallePrestamo::with(['prestamo', 'libro'])->get(), 200);
    }

    public function store(Request $request) {
        $detalle = DetallePrestamo::create($request->all());
        return response()->json($detalle, 201);
    }

    public function show($id) {
        $detalle = DetallePrestamo::with(['prestamo', 'libro'])->find($id);
        return $detalle ? response()->json($detalle, 200) : response()->json(['message' => 'Not found'], 404);
    }

    public function update(Request $request, $id) {
        $detalle = DetallePrestamo::find($id);
        $detalle->update($request->all());
        return response()->json($detalle, 200);
    }

    public function destroy($id) {
        DetallePrestamo::destroy($id);
        return response()->json(['message' => 'Eliminado'], 200);
    }
}