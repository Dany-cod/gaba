<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UsuarioController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:ver usuarios'])->only('index');
        $this->middleware(['auth', 'permission:editar usuarios'])->only(['resetPassword', 'toggleBlock']);
    }

    public function index(): View
    {
        $usuarios = User::with(['roles', 'empleado'])->orderBy('name')->paginate(15);

        return view('administracion.usuarios.index', compact('usuarios'));
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $empleado = $user->empleado;
        $nuevaContrasena = $empleado?->numero_identificacion ?: Str::random(10);

        $user->forceFill([
            'password' => $nuevaContrasena,
        ])->save();

        $mensaje = $empleado
            ? 'La contraseña se restableció usando el CI del empleado.'
            : 'La contraseña se restableció con una nueva clave temporal.';

        return back()->with('status', "{$mensaje} El usuario {$user->name} debe actualizarla en su próximo ingreso.");
    }

    public function toggleBlock(User $user): RedirectResponse
    {
        if ($user->is(Auth::user())) {
            return back()->withErrors([
                'usuarios' => 'No puedes bloquear o desbloquear tu propia cuenta.',
            ]);
        }

        $user->is_blocked = ! $user->is_blocked;
        $user->save();

        $accion = $user->is_blocked ? 'bloqueado' : 'habilitado';

        return back()->with('status', "El usuario {$user->name} ha sido {$accion} correctamente.");
    }
}
