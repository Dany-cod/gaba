<?php

namespace App\Http\Controllers\Inventarios;

use App\Http\Controllers\Controller;
use App\Models\Inventarios\Almacen;
use App\Models\Inventarios\Inventario;
use App\Models\Inventarios\Producto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class InventarioController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:ver inventarios']);
    }

    public function index(Request $request): View
    {
        $almacenes = Almacen::orderBy('nombre')->get();
        $almacenSeleccionado = $request->integer('almacen_id');
        $busqueda = trim((string) $request->get('q', ''));

        $productosQuery = Producto::query()
            ->with(['categoria', 'proveedor'])
            ->when($busqueda, function ($query) use ($busqueda) {
                $query->where(function ($subQuery) use ($busqueda) {
                    $subQuery->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('codigo_sku', 'like', "%{$busqueda}%");
                });
            })
            ->withSum(['inventarios as stock_disponible_total' => function ($query) use ($almacenSeleccionado) {
                if ($almacenSeleccionado) {
                    $query->where('almacen_id', $almacenSeleccionado);
                }
            }], 'cantidad_disponible')
            ->withSum(['inventarios as stock_comprometido_total' => function ($query) use ($almacenSeleccionado) {
                if ($almacenSeleccionado) {
                    $query->where('almacen_id', $almacenSeleccionado);
                }
            }], 'cantidad_comprometida')
            ->withSum(['inventarios as stock_reservado_total' => function ($query) use ($almacenSeleccionado) {
                if ($almacenSeleccionado) {
                    $query->where('almacen_id', $almacenSeleccionado);
                }
            }], 'cantidad_reservada')
            ->withSum(['inventarios as stock_danado_total' => function ($query) use ($almacenSeleccionado) {
                if ($almacenSeleccionado) {
                    $query->where('almacen_id', $almacenSeleccionado);
                }
            }], 'cantidad_danada')
            ->withMax(['inventarios as ultima_actualizacion_stock' => function ($query) use ($almacenSeleccionado) {
                if ($almacenSeleccionado) {
                    $query->where('almacen_id', $almacenSeleccionado);
                }
            }], 'ultima_actualizacion')
            ->orderBy('nombre');

        $productos = $productosQuery->get()->map(function (Producto $producto) {
            $producto->stock_disponible_total = (float) ($producto->stock_disponible_total ?? 0);
            $producto->stock_comprometido_total = (float) ($producto->stock_comprometido_total ?? 0);
            $producto->stock_reservado_total = (float) ($producto->stock_reservado_total ?? 0);
            $producto->stock_danado_total = (float) ($producto->stock_danado_total ?? 0);

            if (! empty($producto->ultima_actualizacion_stock)) {
                $producto->ultima_actualizacion_stock = Carbon::parse($producto->ultima_actualizacion_stock);
            } else {
                $producto->ultima_actualizacion_stock = null;
            }

            $stockMinimo = $producto->stock_minimo !== null ? (float) $producto->stock_minimo : null;
            $stockMaximo = $producto->stock_maximo !== null ? (float) $producto->stock_maximo : null;

            $producto->stock_alerta = $stockMinimo !== null && $producto->stock_disponible_total < $stockMinimo;
            $producto->stock_sobre_maximo = $stockMaximo !== null && $producto->stock_disponible_total > $stockMaximo;

            if ($producto->stock_alerta) {
                $producto->stock_estado = 'bajo';
            } elseif ($producto->stock_sobre_maximo) {
                $producto->stock_estado = 'alto';
            } else {
                $producto->stock_estado = 'optimo';
            }

            return $producto;
        });

        $productosConAlerta = $productos->filter(function (Producto $producto) {
            return $producto->stock_alerta === true;
        })->count();

        return view('inventarios.existencias.index', [
            'productos' => $productos,
            'almacenes' => $almacenes,
            'almacenSeleccionado' => $almacenSeleccionado,
            'busqueda' => $busqueda,
            'productosConAlerta' => $productosConAlerta,
        ]);
    }

    public function show(Inventario $inventario): View
    {
        $inventario->load(['almacen.responsable', 'producto', 'movimientos' => function ($query) {
            $query->latest('fecha_movimiento')->limit(15)->with(['almacenOrigen', 'almacenDestino', 'usuario']);
        }]);

        $movimientosRecientes = $inventario->movimientos;

        return view('inventarios.existencias.show', [
            'inventario' => $inventario,
            'movimientosRecientes' => $movimientosRecientes,
        ]);
    }
}
