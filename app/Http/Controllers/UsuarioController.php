<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UsuarioController extends Controller
{
    /**
     * Mostrar el listado de usuarios.
     */
    public function index()
    {
        $usuarios = User::with('personalMedico')
            ->orderBy('name')
            ->paginate(10);

        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Mostrar el formulario para crear un usuario.
     */
    public function create()
    {
        return view('usuarios.create', ['usuario' => new User()]);
    }

    /**
     * Guardar un nuevo usuario.
     */
    public function store(StoreUserRequest $request)
    {
        User::create($request->validated());

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario creado correctamente.');
    }

    /**
     * Mostrar el formulario para editar un usuario.
     */
    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    /**
     * Actualizar un usuario existente.
     */
    public function update(UpdateUserRequest $request, User $usuario)
    {
        $datos = $request->validated();

        if ($usuario->is($request->user()) && $datos['rol'] !== $usuario->rol) {
            return back()->withInput()
                ->withErrors(['rol' => 'No puedes cambiar tu propio rol.']);
        }

        if (blank($datos['password'] ?? null)) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario actualizado.');
    }

    /**
     * Eliminar un usuario.
     */
    public function destroy(Request $request, User $usuario)
    {
        if ($usuario->is($request->user())) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario eliminado.');
    }
}
