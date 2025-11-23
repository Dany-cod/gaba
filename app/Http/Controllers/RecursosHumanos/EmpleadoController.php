<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\RecursosHumanos\Departamento;
use App\Models\RecursosHumanos\Empleado;
use App\Models\RecursosHumanos\Puesto;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class EmpleadoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver empleados')->only(['index']);
        $this->middleware('permission:crear empleados')->only(['create', 'store']);
        $this->middleware('permission:editar empleados')->only(['edit', 'update']);
        $this->middleware('permission:eliminar empleados')->only(['destroy']);
    }

    public function index(): View
    {
        $empleados = Empleado::with(['departamento', 'puesto', 'supervisor'])->paginate(15);

        return view('recursos-humanos.empleados.index', compact('empleados'));
    }

    public function create(): View
    {
        $departamentos = Departamento::orderBy('nombre')->get();
        $puestos = Puesto::orderBy('nombre')->get();
        $supervisores = Empleado::orderBy('apellidos')->get();
        $roles = Role::orderBy('name')->get();

        return view('recursos-humanos.empleados.create', compact('departamentos', 'puestos', 'supervisores', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $emailRules = [
            'required',
            'email',
            'max:150',
            Rule::unique('empleados', 'correo_electronico'),
            Rule::unique('users', 'email'),
        ];

        $datos = $request->validate([
            'codigo_empleado' => ['required', 'string', 'max:12', 'unique:empleados,codigo_empleado'],
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'numero_identificacion' => ['required', 'string', 'max:50', Rule::unique('empleados', 'numero_identificacion')],
            'correo_electronico' => $emailRules,
            'telefono_principal' => ['nullable', 'string', 'max:30'],
            'departamento_id' => ['nullable', 'exists:departamentos,id'],
            'puesto_id' => ['nullable', 'exists:puestos,id'],
            'supervisor_id' => ['nullable', 'exists:empleados,id'],
            'fecha_ingreso' => ['nullable', 'date'],
            'estado_laboral' => ['required', 'in:activo,inactivo,licencia,retirado'],
            'rol' => ['required', 'exists:roles,name'],
        ]);

        $rolSeleccionado = $datos['rol'];
        $datosEmpleado = collect($datos)->except('rol')->toArray();

        DB::transaction(function () use ($datosEmpleado, $rolSeleccionado) {
            $usuario = User::create([
                'name' => trim($datosEmpleado['nombres'] . ' ' . $datosEmpleado['apellidos']),
                'email' => $datosEmpleado['correo_electronico'],
                'password' => $datosEmpleado['numero_identificacion'],
            ]);

            if ($usuario->exists) {
                $usuario->syncRoles([$rolSeleccionado]);
            }

            Empleado::create(array_merge($datosEmpleado, [
                'usuario_id' => $usuario->id,
            ]));
        });

        return redirect()
            ->route('recursos-humanos.empleados.index')
            ->with('status', 'Empleado registrado correctamente.');
    }

    public function edit(Empleado $empleado): View
    {
        $empleado->load('usuario.roles');

        $departamentos = Departamento::orderBy('nombre')->get();
        $puestos = Puesto::orderBy('nombre')->get();
        $supervisores = Empleado::where('id', '!=', $empleado->id)->orderBy('apellidos')->get();
        $roles = Role::orderBy('name')->get();

        return view('recursos-humanos.empleados.edit', compact('empleado', 'departamentos', 'puestos', 'supervisores', 'roles'));
    }

    public function update(Request $request, Empleado $empleado): RedirectResponse
    {
        $emailRules = [
            'required',
            'email',
            'max:150',
            Rule::unique('empleados', 'correo_electronico')->ignore($empleado->id),
        ];

        if ($empleado->usuario_id) {
            $emailRules[] = Rule::unique('users', 'email')->ignore($empleado->usuario_id);
        } else {
            $emailRules[] = Rule::unique('users', 'email');
        }

        $datos = $request->validate([
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'numero_identificacion' => ['required', 'string', 'max:50', Rule::unique('empleados', 'numero_identificacion')->ignore($empleado->id)],
            'correo_electronico' => $emailRules,
            'telefono_principal' => ['nullable', 'string', 'max:30'],
            'departamento_id' => ['nullable', 'exists:departamentos,id'],
            'puesto_id' => ['nullable', 'exists:puestos,id'],
            'supervisor_id' => ['nullable', 'exists:empleados,id'],
            'fecha_ingreso' => ['nullable', 'date'],
            'estado_laboral' => ['required', 'in:activo,inactivo,licencia,retirado'],
            'rol' => ['required', 'exists:roles,name'],
        ]);

        $numeroAnterior = $empleado->numero_identificacion;
        $rolSeleccionado = $datos['rol'];
        $datosEmpleado = collect($datos)->except('rol')->toArray();

        DB::transaction(function () use ($empleado, $datosEmpleado, $numeroAnterior, $rolSeleccionado) {
            $empleado->update($datosEmpleado);

            $empleado->refresh();

            if ($usuario = $empleado->usuario) {
                $usuario->forceFill([
                    'name' => trim($empleado->nombres . ' ' . $empleado->apellidos),
                    'email' => $empleado->correo_electronico,
                ]);

                if ($numeroAnterior !== $datosEmpleado['numero_identificacion']) {
                    $usuario->password = $datosEmpleado['numero_identificacion'];
                }

                $usuario->save();
                $usuario->syncRoles([$rolSeleccionado]);
            } else {
                $usuario = User::create([
                    'name' => trim($empleado->nombres . ' ' . $empleado->apellidos),
                    'email' => $empleado->correo_electronico,
                    'password' => $datosEmpleado['numero_identificacion'],
                ]);

                $usuario->syncRoles([$rolSeleccionado]);

                $empleado->usuario()->associate($usuario);
                $empleado->save();
            }
        });

        return redirect()
            ->route('recursos-humanos.empleados.index')
            ->with('status', 'Empleado actualizado correctamente.');
    }

    public function destroy(Empleado $empleado): RedirectResponse
    {
        $empleado->delete();

        return redirect()
            ->route('recursos-humanos.empleados.index')
            ->with('status', 'Empleado eliminado correctamente.');
    }
}
