<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrLocation; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class QrLocationController extends Controller
{
    /**
     * Muestra la vista de lista de ubicaciones.
     */
    public function index()
    {
        $locations = QrLocation::all();
        return view('qrcodes', compact('locations')); // 👈 Nueva vista: qrcodes.blade.php
    }

    /**
     * Almacena una nueva ubicación QR.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'codigo_unico' => 'required|string|max:50|unique:qr_location',
            'ubicacion' => 'required|string|max:100',
            'esta_activo' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $location = QrLocation::create([
            'codigo_unico' => strtoupper($request->codigo_unico), // Guardar en mayúsculas
            'ubicacion' => $request->ubicacion,
            'esta_activo' => $request->esta_activo,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ubicación QR creada exitosamente.',
            'location' => $location // 👈 Devuelve la ubicación para pintarla en la tabla
        ], 201);
    }

    /**
     * Actualiza una ubicación QR existente.
     */
    public function update(Request $request, $id)
    {
        $location = QrLocation::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'codigo_unico' => [
                'required', 'string', 'max:50',
                Rule::unique('qr_location')->ignore($location->id),
            ],
            'ubicacion' => 'required|string|max:100',
            'esta_activo' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $location->update([
            'codigo_unico' => strtoupper($request->codigo_unico),
            'ubicacion' => $request->ubicacion,
            'esta_activo' => $request->esta_activo,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ubicación QR actualizada exitosamente.',
            'location' => $location
        ], 200);
    }

    /**
     * Elimina una ubicación QR.
     */
    public function destroy($id)
    {
        $location = QrLocation::findOrFail($id);
        $location->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ubicación QR eliminada exitosamente.'
        ], 200);
    }
}