<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::orderBy('id','desc')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function store(UsuarioRequest $request)
    {
        Usuario::create($request->validated());
        return redirect()->route('usuarios.index')->with('ok','Usuario agregado');
    }

    public function update(UsuarioRequest $request, Usuario $usuario)
    {
        $usuario->update($request->validated());
        return redirect()->route('usuarios.index')->with('ok','Usuario actualizado');
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('ok','Usuario eliminado');
    }
}
