<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PerfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show(Request $request): View
    {
        $usuario = $request->user()->load(['empleado.departamento', 'empleado.puesto', 'empleado.supervisor']);

        return view('perfil.index', [
            'usuario' => $usuario,
        ]);
    }

    public function actualizarPassword(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'password_actual' => ['required'],
            'password_nuevo' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (!Hash::check($datos['password_actual'], $usuario->password)) {
            return back()
                ->withErrors(['password_actual' => 'La contraseña actual no es correcta.'])
                ->withInput($request->except('password_actual', 'password_nuevo', 'password_nuevo_confirmation'));
        }

        $usuario->forceFill([
            'password' => $datos['password_nuevo'],
        ])->save();

        return back()->with('status', 'Tu contraseña se actualizó correctamente.');
    }
}
