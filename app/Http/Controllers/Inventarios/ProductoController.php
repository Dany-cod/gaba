<?php

namespace App\Http\Controllers\Inventarios;

use App\Http\Controllers\Controller;
use App\Models\Compras\Proveedor;
use App\Models\Inventarios\CategoriaProducto;
use App\Models\Inventarios\Producto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver inventarios')->only(['index']);
        $this->middleware('permission:crear inventarios')->only(['create', 'store']);
        $this->middleware('permission:editar inventarios')->only(['edit', 'update']);
        $this->middleware('permission:eliminar inventarios')->only(['destroy']);
    }

    public function index(): View
    {
        $productos = Producto::with(['categoria', 'proveedor'])->orderBy('nombre')->paginate(25);

        return view('inventarios.productos.index', compact('productos'));
    }

    public function create(): View
    {
        $categorias = CategoriaProducto::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get();

        return view('inventarios.productos.create', compact('categorias', 'proveedores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'categoria_id' => ['nullable', 'exists:categorias_productos,id'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'nombre' => ['required', 'string', 'max:150'],
            'codigo_sku' => ['required', 'string', 'max:30', 'unique:productos,codigo_sku'],
            'unidad_medida' => ['required', 'string', 'max:50'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
            'stock_maximo' => ['required', 'numeric', 'gte:stock_minimo'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['nullable', 'numeric', 'min:0'],
            'requiere_lote' => ['boolean'],
            'requiere_serial' => ['boolean'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $datos['requiere_lote'] = $request->boolean('requiere_lote');
        $datos['requiere_serial'] = $request->boolean('requiere_serial');

        Producto::create($datos);

        return redirect()
            ->route('inventarios.productos.index')
            ->with('status', 'Producto registrado correctamente.');
    }

    public function edit(Producto $producto): View
    {
        $categorias = CategoriaProducto::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('nombre')->get();

        return view('inventarios.productos.edit', compact('producto', 'categorias', 'proveedores'));
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validate([
            'categoria_id' => ['nullable', 'exists:categorias_productos,id'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'nombre' => ['required', 'string', 'max:150'],
            'codigo_sku' => ['required', 'string', 'max:30', 'unique:productos,codigo_sku,' . $producto->id],
            'unidad_medida' => ['required', 'string', 'max:50'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
            'stock_maximo' => ['required', 'numeric', 'gte:stock_minimo'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['nullable', 'numeric', 'min:0'],
            'requiere_lote' => ['boolean'],
            'requiere_serial' => ['boolean'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $datos['requiere_lote'] = $request->boolean('requiere_lote');
        $datos['requiere_serial'] = $request->boolean('requiere_serial');

        $producto->update($datos);

        return redirect()
            ->route('inventarios.productos.index')
            ->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $producto->delete();

        return redirect()
            ->route('inventarios.productos.index')
            ->with('status', 'Producto eliminado.');
    }
}
