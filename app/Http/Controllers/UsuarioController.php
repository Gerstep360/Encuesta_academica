<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // CU2 – Listar usuarios
    public function index()
    {
        $usuarios = Usuario::latest()->get();
        return view('usuarios.index', compact('usuarios'));
    }

    // CU2 – Form de registro
    public function create()
    {
        return view('usuarios.create');
    }

    // CU2 – Guardar usuario
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'   => 'required|string|max:100',
            'email'    => 'required|email|unique:usuarios,email',
            'password' => 'required|min:6',
            'rol'      => 'required|in:direccion,secretaria,docente,estudiante',
        ]);

        $data['password'] = Hash::make($data['password']);
        Usuario::create($data);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado');
    }
}
