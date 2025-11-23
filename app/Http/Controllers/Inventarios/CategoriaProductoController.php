<?php

namespace App\Http\Controllers\Inventarios;

use App\Http\Controllers\Controller;
use App\Models\Inventarios\CategoriaProducto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaProductoController extends Controller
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
        $categorias = CategoriaProducto::orderBy('nombre')->paginate(20);

        return view('inventarios.categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('inventarios.categorias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120', 'unique:categorias_productos,nombre'],
            'codigo' => ['required', 'string', 'max:20', 'unique:categorias_productos,codigo'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ]);

        CategoriaProducto::create($datos);

        return redirect()
            ->route('inventarios.categorias.index')
            ->with('status', 'Categoría creada correctamente.');
    }

    public function edit(CategoriaProducto $categoria): View
    {
        return view('inventarios.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, CategoriaProducto $categoria): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120', Rule::unique('categorias_productos', 'nombre')->ignore($categoria->id)],
            'codigo' => ['required', 'string', 'max:20', Rule::unique('categorias_productos', 'codigo')->ignore($categoria->id)],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ]);

        $categoria->update($datos);

        return redirect()
            ->route('inventarios.categorias.index')
            ->with('status', 'Categoría actualizada correctamente.');
    }

    public function destroy(CategoriaProducto $categoria): RedirectResponse
    {
        $categoria->delete();

        return redirect()
            ->route('inventarios.categorias.index')
            ->with('status', 'Categoría eliminada correctamente.');
    }
}
