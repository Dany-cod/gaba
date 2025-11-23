<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use App\Models\Compras\Compra;
use App\Models\Compras\Proveedor;
use App\Models\Institucion;
use App\Models\Inventarios\Almacen;
use App\Models\Inventarios\CategoriaProducto;
use App\Models\Inventarios\MovimientoInventario;
use App\Models\Inventarios\Producto;
use App\Services\InventarioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Dompdf\Dompdf;
use Dompdf\Options;

class CompraController extends Controller
{
    public function __construct(private readonly InventarioService $inventarioService)
    {
        $this->middleware('auth');
        $this->middleware('permission:ver compras')->only(['index', 'recibo']);
        $this->middleware('permission:crear compras')->only(['create', 'store']);
    }

    public function index(): View
    {
        $compras = Compra::with(['proveedor', 'categoria', 'producto', 'almacen', 'usuario'])
            ->latest('fecha_compra')
            ->get();

        return view('comercial.compras.index', compact('compras'));
    }

    public function create(): View
    {
        $proveedores = Proveedor::orderBy('nombre')->get();
        $categorias = CategoriaProducto::orderBy('nombre')->get();
        $productos = Producto::with('categoria')->orderBy('nombre')->get();
        $almacenes = Almacen::orderBy('nombre')->get();

        return view('comercial.compras.create', compact('proveedores', 'categorias', 'productos', 'almacenes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'categoria_id' => ['required', 'exists:categorias_productos,id'],
            'producto_id' => ['required', 'exists:productos,id'],
            'almacen_id' => ['required', 'exists:almacenes,id'],
            'fecha_compra' => ['required', 'date'],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'precio_unitario' => ['required', 'numeric', 'min:0'],
            'notas' => ['nullable', 'string'],
        ]);

        $producto = Producto::findOrFail($datos['producto_id']);
        $categoriaId = (int) $datos['categoria_id'];

        if ($producto->categoria_id && (int) $producto->categoria_id !== $categoriaId) {
            throw ValidationException::withMessages([
                'categoria_id' => 'La categoría seleccionada no coincide con la categoría del producto.',
            ]);
        }

        $cantidad = (float) $datos['cantidad'];
        $precioUnitario = (float) $datos['precio_unitario'];
        $total = round($cantidad * $precioUnitario, 2);
        $usuario = $request->user();

        $compra = DB::transaction(function () use ($datos, $producto, $categoriaId, $cantidad, $precioUnitario, $total, $usuario) {
            $compra = Compra::create([
                'proveedor_id' => $datos['proveedor_id'] ?? null,
                'categoria_id' => $categoriaId,
                'producto_id' => $producto->id,
                'almacen_id' => $datos['almacen_id'],
                'usuario_id' => $usuario?->id,
                'fecha_compra' => $datos['fecha_compra'],
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'total' => $total,
                'notas' => $datos['notas'] ?? null,
            ]);

            $producto->update([
                'precio_compra' => $precioUnitario,
                'categoria_id' => $producto->categoria_id ?: $categoriaId,
            ]);

            $inventario = $this->inventarioService->ajustarInventario(
                (int) $datos['almacen_id'],
                $producto->id,
                $cantidad,
                false
            );

            MovimientoInventario::create([
                'inventario_id' => $inventario->id,
                'producto_id' => $producto->id,
                'almacen_destino_id' => $datos['almacen_id'],
                'usuario_id' => $usuario?->id,
                'tipo_movimiento' => 'entrada',
                'cantidad' => $cantidad,
                'costo_unitario' => $precioUnitario,
                'fecha_movimiento' => $datos['fecha_compra'],
                'referencia' => 'Compra #' . str_pad((string) $compra->id, 6, '0', STR_PAD_LEFT),
                'motivo' => 'Ingreso por compra',
                'observaciones' => $datos['notas'] ?? null,
                'metadatos' => ['compra_id' => $compra->id],
            ]);

            return $compra;
        });

        return redirect()
            ->route('comercial.compras.index')
            ->with('status', 'Compra registrada correctamente (#' . str_pad((string) $compra->id, 6, '0', STR_PAD_LEFT) . ').');
    }

    public function recibo(Compra $compra)
    {
        $compra->load(['proveedor', 'categoria', 'producto', 'almacen', 'usuario']);

        $institucion = Institucion::primera();

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('comercial.compras.recibo', [
            'compra' => $compra,
            'institucion' => $institucion,
        ])->render());
        $pdf->setPaper('letter');
        $pdf->render();

        $nombreArchivo = 'recibo-compra-' . str_pad((string) $compra->id, 6, '0', STR_PAD_LEFT) . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $nombreArchivo . '"',
        ]);
    }
}
