<?php

namespace App\Http\Controllers\Ventas;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Cliente;
use App\Models\Institucion;
use App\Models\Inventarios\Almacen;
use App\Models\Inventarios\CategoriaProducto;
use App\Models\Inventarios\MovimientoInventario;
use App\Models\Inventarios\Producto;
use App\Models\Ventas\Venta;
use App\Services\InventarioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Dompdf\Dompdf;
use Dompdf\Options;

class VentaController extends Controller
{
    public function __construct(private readonly InventarioService $inventarioService)
    {
        $this->middleware('auth');
        $this->middleware('permission:ver ventas')->only(['index', 'recibo']);
        $this->middleware('permission:crear ventas')->only(['create', 'store']);
    }

    public function index(): View
    {
        $ventas = Venta::with(['cliente', 'categoria', 'producto', 'almacen', 'usuario'])
            ->latest('fecha_venta')
            ->get();

        return view('comercial.ventas.index', compact('ventas'));
    }

    public function create(): View
    {
        $clientes = Cliente::orderBy('nombre')->get();
        $categorias = CategoriaProducto::orderBy('nombre')->get();
        $productos = Producto::with('categoria')->orderBy('nombre')->get();
        $almacenes = Almacen::orderBy('nombre')->get();

        return view('comercial.ventas.create', compact('clientes', 'categorias', 'productos', 'almacenes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'cliente_id' => ['nullable', 'exists:clientes,id'],
            'categoria_id' => ['required', 'exists:categorias_productos,id'],
            'producto_id' => ['required', 'exists:productos,id'],
            'almacen_id' => ['required', 'exists:almacenes,id'],
            'fecha_venta' => ['required', 'date'],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'precio_unitario' => ['required', 'numeric', 'min:0.01'],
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
        $costoUnitario = (float) ($producto->precio_compra ?? 0);
        $total = round($cantidad * $precioUnitario, 2);
        $usuario = $request->user();

        $venta = DB::transaction(function () use ($datos, $producto, $categoriaId, $cantidad, $precioUnitario, $costoUnitario, $total, $usuario) {
            $inventario = $this->inventarioService->ajustarInventario(
                (int) $datos['almacen_id'],
                $producto->id,
                -$cantidad,
                true
            );

            $venta = Venta::create([
                'cliente_id' => $datos['cliente_id'] ?? null,
                'categoria_id' => $categoriaId,
                'producto_id' => $producto->id,
                'almacen_id' => $datos['almacen_id'],
                'usuario_id' => $usuario?->id,
                'fecha_venta' => $datos['fecha_venta'],
                'cantidad' => $cantidad,
                'costo_unitario' => $costoUnitario,
                'precio_unitario' => $precioUnitario,
                'total' => $total,
                'notas' => $datos['notas'] ?? null,
            ]);

            $producto->update([
                'precio_venta' => $precioUnitario,
                'categoria_id' => $producto->categoria_id ?: $categoriaId,
            ]);

            MovimientoInventario::create([
                'inventario_id' => $inventario->id,
                'producto_id' => $producto->id,
                'almacen_origen_id' => $datos['almacen_id'],
                'usuario_id' => $usuario?->id,
                'tipo_movimiento' => 'salida',
                'cantidad' => $cantidad,
                'costo_unitario' => $costoUnitario,
                'fecha_movimiento' => $datos['fecha_venta'],
                'referencia' => 'Venta #' . str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT),
                'motivo' => 'Salida por venta',
                'observaciones' => $datos['notas'] ?? null,
                'metadatos' => ['venta_id' => $venta->id],
            ]);

            return $venta;
        });

        return redirect()
            ->route('comercial.ventas.index')
            ->with('status', 'Venta registrada correctamente (#' . str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT) . ').');
    }

    public function recibo(Venta $venta)
    {
        $venta->load(['cliente', 'categoria', 'producto', 'almacen', 'usuario']);

        $institucion = Institucion::primera();

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('comercial.ventas.recibo', [
            'venta' => $venta,
            'institucion' => $institucion,
        ])->render());
        $pdf->setPaper('letter');
        $pdf->render();

        $nombreArchivo = 'recibo-venta-' . str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT) . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $nombreArchivo . '"',
        ]);
    }
}
