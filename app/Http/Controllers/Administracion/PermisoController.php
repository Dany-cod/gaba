<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermisoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver permisos')->only(['index']);
        $this->middleware('permission:crear permisos')->only(['create', 'store']);
        $this->middleware('permission:editar permisos')->only(['edit', 'update']);
        $this->middleware('permission:eliminar permisos')->only(['destroy']);
    }

    public function index(): View
    {
        $permisos = Permission::query()
            ->with('roles')
            ->orderBy('name')
            ->paginate(20);

        return view('administracion.permisos.index', compact('permisos'));
    }

    public function create(): View
    {
        $roles = Role::orderBy('name')->get();

        return view('administracion.permisos.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        DB::transaction(function () use ($datos) {
            /** @var Permission $permiso */
            $permiso = Permission::create([
                'name' => $datos['name'],
                'guard_name' => 'web',
            ]);

            if (! empty($datos['roles'])) {
                $permiso->assignRole($datos['roles']);
            }
        });

        return redirect()
            ->route('administracion.permisos.index')
            ->with('status', 'Permiso creado correctamente.');
    }

    public function edit(Permission $permiso): View
    {
        $permiso->load('roles');
        $roles = Role::orderBy('name')->get();
        $rolesAsignados = $permiso->roles->pluck('name')->toArray();

        return view('administracion.permisos.edit', compact('permiso', 'roles', 'rolesAsignados'));
    }

    public function update(Request $request, Permission $permiso): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name,' . $permiso->id],
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        DB::transaction(function () use ($permiso, $datos) {
            $permiso->update(['name' => $datos['name']]);

            $rolesSeleccionados = $datos['roles'] ?? [];
            $permiso->syncRoles($rolesSeleccionados);
        });

        return redirect()
            ->route('administracion.permisos.index')
            ->with('status', 'Permiso actualizado correctamente.');
    }

    public function destroy(Permission $permiso): RedirectResponse
    {
        if ($permiso->name === 'ver permisos') {
            return redirect()
                ->route('administracion.permisos.index')
                ->with('status', 'No se puede eliminar el permiso base "ver permisos".');
        }

        $permiso->delete();

        return redirect()
            ->route('administracion.permisos.index')
            ->with('status', 'Permiso eliminado correctamente.');
    }
}
