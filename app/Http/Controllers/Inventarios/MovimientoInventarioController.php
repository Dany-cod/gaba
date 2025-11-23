<?php

namespace App\Http\Controllers\Inventarios;

use App\Http\Controllers\Controller;
use App\Models\Inventarios\Almacen;
use App\Models\Inventarios\MovimientoInventario;
use App\Models\Inventarios\Producto;
use App\Services\InventarioService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MovimientoInventarioController extends Controller
{
    public function __construct(private readonly InventarioService $inventarioService)
    {
        $this->middleware(['auth', 'permission:ver movimientos_inventario'])->only('index');
        $this->middleware(['auth', 'permission:registrar movimientos_inventario'])->only(['create', 'store']);
    }

    public function index(): View
    {
        $movimientos = MovimientoInventario::with(['producto', 'almacenOrigen', 'almacenDestino', 'usuario'])
            ->latest('fecha_movimiento')
            ->paginate(30);

        return view('inventarios.movimientos.index', compact('movimientos'));
    }

    public function create(): View
    {
        $almacenes = Almacen::orderBy('nombre')->get();
        $productos = Producto::orderBy('nombre')->get();

        return view('inventarios.movimientos.create', compact('almacenes', 'productos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'tipo_movimiento' => ['required', Rule::in(['entrada', 'salida', 'traslado', 'ajuste'])],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'costo_unitario' => ['nullable', 'numeric', 'min:0'],
            'fecha_movimiento' => ['nullable', 'date'],
            'referencia' => ['nullable', 'string', 'max:100'],
            'motivo' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
            'almacen_origen_id' => ['nullable', 'exists:almacenes,id'],
            'almacen_destino_id' => ['nullable', 'exists:almacenes,id'],
            'ajuste_sentido' => ['nullable', Rule::in(['incremento', 'decremento'])],
        ]);

        $usuario = $request->user();

        DB::transaction(function () use ($datos, $usuario) {
            $tipo = $datos['tipo_movimiento'];
            $cantidad = (float) $datos['cantidad'];
            $productoId = (int) $datos['producto_id'];

            $inventarioPrincipal = null;

            if ($tipo === 'entrada') {
                $almacenDestino = $datos['almacen_destino_id'] ?? null;
                if (! $almacenDestino) {
                    throw ValidationException::withMessages([
                        'almacen_destino_id' => 'Debes seleccionar un almacén destino para una entrada de inventario.',
                    ]);
                }

                $inventarioPrincipal = $this->inventarioService->ajustarInventario($almacenDestino, $productoId, $cantidad, false);
            }

            if ($tipo === 'salida') {
                $almacenOrigen = $datos['almacen_origen_id'] ?? null;
                if (! $almacenOrigen) {
                    throw ValidationException::withMessages([
                        'almacen_origen_id' => 'Debes seleccionar un almacén origen para registrar una salida de inventario.',
                    ]);
                }

                $inventarioPrincipal = $this->inventarioService->ajustarInventario($almacenOrigen, $productoId, -$cantidad, true);
            }

            if ($tipo === 'traslado') {
                $almacenOrigen = $datos['almacen_origen_id'] ?? null;
                $almacenDestino = $datos['almacen_destino_id'] ?? null;

                if (! $almacenOrigen || ! $almacenDestino) {
                    throw ValidationException::withMessages([
                        'almacen_destino_id' => 'Debes seleccionar almacén origen y destino para el traslado.',
                    ]);
                }

                $this->inventarioService->ajustarInventario($almacenOrigen, $productoId, -$cantidad, true);
                $inventarioPrincipal = $this->inventarioService->ajustarInventario($almacenDestino, $productoId, $cantidad, false);
            }

            if ($tipo === 'ajuste') {
                $sentido = $datos['ajuste_sentido'] ?? null;
                $almacenDestino = $datos['almacen_destino_id'] ?? $datos['almacen_origen_id'];

                if (! $almacenDestino) {
                    throw ValidationException::withMessages([
                        'almacen_destino_id' => 'Debes seleccionar el almacén a ajustar.',
                    ]);
                }

                if (! $sentido) {
                    throw ValidationException::withMessages([
                        'ajuste_sentido' => 'Debes indicar si el ajuste incrementa o decrementa las existencias.',
                    ]);
                }

                $delta = $sentido === 'incremento' ? $cantidad : -$cantidad;
                $inventarioPrincipal = $this->inventarioService->ajustarInventario($almacenDestino, $productoId, $delta, $delta < 0);
            }

            $fechaMovimiento = $datos['fecha_movimiento'] ?? now();

            MovimientoInventario::create([
                'inventario_id' => $inventarioPrincipal?->id,
                'producto_id' => $productoId,
                'almacen_origen_id' => $datos['almacen_origen_id'] ?? null,
                'almacen_destino_id' => $datos['almacen_destino_id'] ?? null,
                'usuario_id' => $usuario?->id,
                'tipo_movimiento' => $tipo,
                'cantidad' => $cantidad,
                'costo_unitario' => $datos['costo_unitario'] ?? null,
                'fecha_movimiento' => $fechaMovimiento,
                'referencia' => $datos['referencia'] ?? null,
                'motivo' => $datos['motivo'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
                'metadatos' => $tipo === 'ajuste' ? ['sentido' => $datos['ajuste_sentido']] : null,
            ]);
        });

        return redirect()
            ->route('inventarios.movimientos.index')
            ->with('status', 'Movimiento registrado correctamente.');
    }

}
