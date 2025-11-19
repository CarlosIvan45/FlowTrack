<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AtUser;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        // Obtenemos solo usuarios donde el rol NO sea 'superadministrador'
        $empleados = AtUser::where('rol', '!=', 'superadministrador')->get();
        
        // Retornamos la vista y pasamos la variable 'empleados'
        return view('dashboard/dashboardusers', compact('empleados'));
    }

    public function store(Request $request)
    {
        // 1. Validación del servidor
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            // Valida que la matrícula sea única en la tabla 'at_users'
            'matricula' => 'required|string|max:45|unique:at_users', 
            'email' => 'required|string|email|max:150|unique:at_users',
            'password' => 'required|string|min:8',
            'rol' => 'required|string|in:empleado,colaborador,superadministrador',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 2. Crear el usuario
        // Usamos AtUser::create. Tu modelo AtUser se encarga de hashear 
        // la contraseña automáticamente gracias a: protected $casts = ['password' => 'hashed']
        $user = AtUser::create([
            'nombre' => $request->nombre,
            'matricula' => $request->matricula,
            'email' => $request->email,
            'password' => $request->password, 
            'rol' => $request->rol,
        ]);

        // 3. Devolver respuesta JSON con el nuevo usuario
        return response()->json([
            'success' => true,
            'message' => 'Empleado creado exitosamente.',
            'user' => $user // Devuelve el usuario para "pintarlo" en la tabla
        ], 201);
    }

    public function update(Request $request, $id)
    {
        // 1. Encontrar el usuario
        $user = AtUser::findOrFail($id);

        // 2. Validación (ignorando el 'unique' para el usuario actual)
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'matricula' => [
                'required',
                'string',
                'max:45',
                Rule::unique('at_users')->ignore($user->id), // Ignorar este ID
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('at_users')->ignore($user->id), // Ignorar este ID
            ],
            'password' => 'nullable|string|min:8', // 👈 Password es opcional
            'rol' => 'required|string|in:empleado,colaborador,superadministrador',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 3. Actualizar los datos
        $data = $request->except('password');

        // 4. Actualizar contraseña SÓLO si se proporcionó una nueva
        if ($request->filled('password')) {
            $data['password'] = $request->password; // El 'cast' en el modelo AtUser la hasheará
        }

        $user->update($data);

        // 5. Devolver respuesta
        return response()->json([
            'success' => true,
            'message' => 'Empleado actualizado exitosamente.',
            'user' => $user // Devuelve el usuario actualizado
        ], 200);
    }

    /**
     * 🔑 NUEVO: Elimina un usuario.
     */
    public function destroy($id)
    {
        $user = AtUser::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Empleado eliminado exitosamente.'
        ], 200);
    }

}
