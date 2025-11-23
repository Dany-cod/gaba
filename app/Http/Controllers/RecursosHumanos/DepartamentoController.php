<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\RecursosHumanos\Departamento;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver departamentos')->only(['index']);
        $this->middleware('permission:crear departamentos')->only(['create', 'store']);
        $this->middleware('permission:editar departamentos')->only(['edit', 'update']);
        $this->middleware('permission:eliminar departamentos')->only(['destroy']);
    }

    public function index(): View
    {
        $departamentos = Departamento::with('responsable')->orderBy('nombre')->paginate(15);

        return view('recursos-humanos.departamentos.index', compact('departamentos'));
    }

    public function create(): View
    {
        return view('recursos-humanos.departamentos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'codigo' => ['required', 'string', 'max:10', 'unique:departamentos,codigo'],
            'descripcion' => ['nullable', 'string'],
        ]);

        Departamento::create($datos);

        return redirect()
            ->route('recursos-humanos.departamentos.index')
            ->with('status', 'Departamento creado con éxito.');
    }

    public function edit(Departamento $departamento): View
    {
        return view('recursos-humanos.departamentos.edit', compact('departamento'));
    }

    public function update(Request $request, Departamento $departamento): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'codigo' => ['required', 'string', 'max:10', 'unique:departamentos,codigo,' . $departamento->id],
            'descripcion' => ['nullable', 'string'],
        ]);

        $departamento->update($datos);

        return redirect()
            ->route('recursos-humanos.departamentos.index')
            ->with('status', 'Departamento actualizado con éxito.');
    }

    public function destroy(Departamento $departamento): RedirectResponse
    {
        $departamento->delete();

        return redirect()
            ->route('recursos-humanos.departamentos.index')
            ->with('status', 'Departamento eliminado.');
    }
}
