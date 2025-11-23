<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use App\Models\Compras\Proveedor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver proveedores')->only('index');
        $this->middleware('permission:crear proveedores')->only(['create', 'store']);
        $this->middleware('permission:editar proveedores')->only(['edit', 'update']);
        $this->middleware('permission:eliminar proveedores')->only('destroy');
    }

    public function index(): View
    {
        $proveedores = Proveedor::orderBy('nombre')->paginate(25);

        return view('comercial.proveedores.index', compact('proveedores'));
    }

    public function create(): View
    {
        return view('comercial.proveedores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'razon_social' => ['nullable', 'string', 'max:180'],
            'nit' => ['nullable', 'string', 'max:50', 'unique:proveedores,nit'],
            'correo_electronico' => ['nullable', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:180'],
            'ciudad' => ['nullable', 'string', 'max:120'],
            'departamento' => ['nullable', 'string', 'max:120'],
            'pais' => ['nullable', 'string', 'max:120'],
            'contacto' => ['nullable', 'string', 'max:150'],
            'telefono_contacto' => ['nullable', 'string', 'max:50'],
            'estado' => ['nullable', 'in:activo,inactivo'],
        ]);

        $datos['estado'] = $datos['estado'] ?? 'activo';

        Proveedor::create($datos);

        return redirect()
            ->route('comercial.proveedores.index')
            ->with('status', 'Proveedor registrado correctamente.');
    }

    public function edit(Proveedor $proveedor): View
    {
        return view('comercial.proveedores.edit', ['proveedor' => $proveedor]);
    }

    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'razon_social' => ['nullable', 'string', 'max:180'],
            'nit' => ['nullable', 'string', 'max:50', 'unique:proveedores,nit,' . $proveedor->id],
            'correo_electronico' => ['nullable', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:180'],
            'ciudad' => ['nullable', 'string', 'max:120'],
            'departamento' => ['nullable', 'string', 'max:120'],
            'pais' => ['nullable', 'string', 'max:120'],
            'contacto' => ['nullable', 'string', 'max:150'],
            'telefono_contacto' => ['nullable', 'string', 'max:50'],
            'estado' => ['nullable', 'in:activo,inactivo'],
        ]);

        $datos['estado'] = $datos['estado'] ?? 'activo';

        $proveedor->update($datos);

        return redirect()
            ->route('comercial.proveedores.index')
            ->with('status', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->delete();

        return redirect()
            ->route('comercial.proveedores.index')
            ->with('status', 'Proveedor eliminado.');
    }
}
