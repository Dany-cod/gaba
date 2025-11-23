<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Cliente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver clientes')->only('index');
        $this->middleware('permission:crear clientes')->only(['create', 'store']);
        $this->middleware('permission:editar clientes')->only(['edit', 'update']);
        $this->middleware('permission:eliminar clientes')->only('destroy');
    }

    public function index(): View
    {
        $clientes = Cliente::orderBy('nombre')->paginate(25);

        return view('comercial.clientes.index', compact('clientes'));
    }

    public function create(): View
    {
        return view('comercial.clientes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'razon_social' => ['nullable', 'string', 'max:180'],
            'nit' => ['nullable', 'string', 'max:50', 'unique:clientes,nit'],
            'correo_electronico' => ['nullable', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'nombre_contacto' => ['nullable', 'string', 'max:150'],
            'telefono_contacto' => ['nullable', 'string', 'max:50'],
            'estado' => ['nullable', 'in:activo,inactivo'],
            'notas' => ['nullable', 'string'],
        ]);

        $datos['estado'] = $datos['estado'] ?? 'activo';

        Cliente::create($datos);

        return redirect()
            ->route('comercial.clientes.index')
            ->with('status', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente): View
    {
        return view('comercial.clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'razon_social' => ['nullable', 'string', 'max:180'],
            'nit' => ['nullable', 'string', 'max:50', 'unique:clientes,nit,' . $cliente->id],
            'correo_electronico' => ['nullable', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'nombre_contacto' => ['nullable', 'string', 'max:150'],
            'telefono_contacto' => ['nullable', 'string', 'max:50'],
            'estado' => ['nullable', 'in:activo,inactivo'],
            'notas' => ['nullable', 'string'],
        ]);

        $datos['estado'] = $datos['estado'] ?? 'activo';

        $cliente->update($datos);

        return redirect()
            ->route('comercial.clientes.index')
            ->with('status', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        $cliente->delete();

        return redirect()
            ->route('comercial.clientes.index')
            ->with('status', 'Cliente eliminado.');
    }
}
