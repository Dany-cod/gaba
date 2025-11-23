<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\RecursosHumanos\Departamento;
use App\Models\RecursosHumanos\Puesto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PuestoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver puestos')->only(['index']);
        $this->middleware('permission:crear puestos')->only(['create', 'store']);
        $this->middleware('permission:editar puestos')->only(['edit', 'update']);
        $this->middleware('permission:eliminar puestos')->only(['destroy']);
    }

    public function index(): View
    {
        $puestos = Puesto::with('departamento')->orderBy('nombre')->paginate(20);

        return view('recursos-humanos.puestos.index', compact('puestos'));
    }

    public function create(): View
    {
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('recursos-humanos.puestos.create', compact('departamentos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'departamento_id' => ['required', 'exists:departamentos,id'],
            'nombre' => ['required', 'string', 'max:120'],
            'codigo' => ['required', 'string', 'max:15', 'unique:puestos,codigo'],
            'tipo_salario' => ['required', 'in:mensual,por_hora,por_contrato'],
            'salario_base' => ['nullable', 'numeric', 'min:0'],
            'horas_semanales' => ['nullable', 'integer', 'min:0', 'max:168'],
            'descripcion' => ['nullable', 'string'],
        ]);

        Puesto::create($datos);

        return redirect()
            ->route('recursos-humanos.puestos.index')
            ->with('status', 'Puesto creado con éxito.');
    }

    public function edit(Puesto $puesto): View
    {
        $departamentos = Departamento::orderBy('nombre')->get();

        return view('recursos-humanos.puestos.edit', compact('puesto', 'departamentos'));
    }

    public function update(Request $request, Puesto $puesto): RedirectResponse
    {
        $datos = $request->validate([
            'departamento_id' => ['required', 'exists:departamentos,id'],
            'nombre' => ['required', 'string', 'max:120'],
            'codigo' => ['required', 'string', 'max:15', 'unique:puestos,codigo,' . $puesto->id],
            'tipo_salario' => ['required', 'in:mensual,por_hora,por_contrato'],
            'salario_base' => ['nullable', 'numeric', 'min:0'],
            'horas_semanales' => ['nullable', 'integer', 'min:0', 'max:168'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $puesto->update($datos);

        return redirect()
            ->route('recursos-humanos.puestos.index')
            ->with('status', 'Puesto actualizado con éxito.');
    }

    public function destroy(Puesto $puesto): RedirectResponse
    {
        $puesto->delete();

        return redirect()
            ->route('recursos-humanos.puestos.index')
            ->with('status', 'Puesto eliminado.');
    }
}
