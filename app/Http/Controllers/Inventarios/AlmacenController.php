<?php

namespace App\Http\Controllers\Inventarios;

use App\Http\Controllers\Controller;
use App\Models\Inventarios\Almacen;
use App\Models\RecursosHumanos\Empleado;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlmacenController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:ver inventarios'])->only('index');
        $this->middleware(['auth', 'permission:crear inventarios'])->only(['create', 'store']);
        $this->middleware(['auth', 'permission:editar inventarios'])->only(['edit', 'update']);
        $this->middleware(['auth', 'permission:eliminar inventarios'])->only('destroy');
    }

    public function index(): View
    {
        $almacenes = Almacen::with('responsable')->orderBy('nombre')->paginate(15);

        return view('inventarios.almacenes.index', compact('almacenes'));
    }

    public function create(): View
    {
        $responsables = Empleado::orderBy('apellidos')->get();

        return view('inventarios.almacenes.create', compact('responsables'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'codigo' => ['required', 'string', 'max:20', 'unique:almacenes,codigo'],
            'tipo' => ['required', Rule::in(['principal', 'secundario', 'transito', 'devoluciones'])],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:120'],
            'departamento' => ['nullable', 'string', 'max:120'],
            'pais' => ['nullable', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'responsable_id' => ['nullable', 'exists:empleados,id'],
            'notas' => ['nullable', 'string'],
        ]);

        Almacen::create($datos);

        return redirect()
            ->route('inventarios.almacenes.index')
            ->with('status', 'Almacén registrado correctamente.');
    }

    public function edit(Almacen $almacene): View
    {
        $responsables = Empleado::orderBy('apellidos')->get();

        return view('inventarios.almacenes.edit', [
            'almacen' => $almacene,
            'responsables' => $responsables,
        ]);
    }

    public function update(Request $request, Almacen $almacene): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'codigo' => ['required', 'string', 'max:20', Rule::unique('almacenes', 'codigo')->ignore($almacene->id)],
            'tipo' => ['required', Rule::in(['principal', 'secundario', 'transito', 'devoluciones'])],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:120'],
            'departamento' => ['nullable', 'string', 'max:120'],
            'pais' => ['nullable', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'responsable_id' => ['nullable', 'exists:empleados,id'],
            'notas' => ['nullable', 'string'],
        ]);

        $almacene->update($datos);

        return redirect()
            ->route('inventarios.almacenes.index')
            ->with('status', 'Almacén actualizado correctamente.');
    }

    public function destroy(Almacen $almacene): RedirectResponse
    {
        if ($almacene->inventarios()->exists()) {
            return redirect()
                ->route('inventarios.almacenes.index')
                ->withErrors(['almacenes' => 'El almacén tiene existencias asociadas y no puede eliminarse.']);
        }

        $almacene->delete();

        return redirect()
            ->route('inventarios.almacenes.index')
            ->with('status', 'Almacén eliminado correctamente.');
    }
}
