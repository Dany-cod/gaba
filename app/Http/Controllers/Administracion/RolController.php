<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver roles')->only(['index']);
        $this->middleware('permission:crear roles')->only(['create', 'store']);
        $this->middleware('permission:editar roles')->only(['edit', 'update']);
        $this->middleware('permission:eliminar roles')->only(['destroy']);
    }

    public function index(): View
    {
        $roles = Role::query()
            ->with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->paginate(15);

        return view('administracion.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permisos = Permission::orderBy('name')->get();

        return view('administracion.roles.create', compact('permisos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        DB::transaction(function () use ($datos) {
            /** @var Role $rol */
            $rol = Role::create([
                'name' => $datos['name'],
                'guard_name' => 'web',
            ]);

            if (! empty($datos['permissions'])) {
                $rol->syncPermissions($datos['permissions']);
            }
        });

        return redirect()
            ->route('administracion.roles.index')
            ->with('status', 'Rol creado correctamente.');
    }

    public function edit(Role $rol): View
    {
        $rol->load('permissions');
        $permisos = Permission::orderBy('name')->get();
        $permisosAsignados = $rol->permissions->pluck('name')->toArray();

        return view('administracion.roles.edit', compact('rol', 'permisos', 'permisosAsignados'));
    }

    public function update(Request $request, Role $rol): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $rol->id],
            'permissions' => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        DB::transaction(function () use ($rol, $datos) {
            $rol->update(['name' => $datos['name']]);

            $permisosSeleccionados = $datos['permissions'] ?? [];
            $rol->syncPermissions($permisosSeleccionados);
        });

        return redirect()
            ->route('administracion.roles.index')
            ->with('status', 'Rol actualizado correctamente.');
    }

    public function destroy(Role $rol): RedirectResponse
    {
        if (in_array($rol->name, ['administrador'])) {
            return redirect()
                ->route('administracion.roles.index')
                ->with('status', 'No se puede eliminar el rol administrador por defecto.');
        }

        $rol->delete();

        return redirect()
            ->route('administracion.roles.index')
            ->with('status', 'Rol eliminado correctamente.');
    }
}
