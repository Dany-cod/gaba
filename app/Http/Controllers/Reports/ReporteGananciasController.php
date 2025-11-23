<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Compras\Compra;
use App\Models\Inventarios\Producto;
use App\Models\Ventas\Venta;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReporteGananciasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver reportes_financieros')->only('index');
    }

    public function index(): View
    {
        $comprasAgrupadas = Compra::select([
            'producto_id',
            DB::raw('SUM(cantidad) as total_cantidad'),
            DB::raw('SUM(total) as total_monto'),
        ])->groupBy('producto_id')->get()->keyBy('producto_id');

        $ventasAgrupadas = Venta::select([
            'producto_id',
            DB::raw('SUM(cantidad) as total_cantidad'),
            DB::raw('SUM(total) as total_monto'),
        ])->groupBy('producto_id')->get()->keyBy('producto_id');

        $productoIds = $comprasAgrupadas->keys()->merge($ventasAgrupadas->keys())->unique();
        $productos = Producto::with('categoria')->whereIn('id', $productoIds)->get()->keyBy('id');

        $resumen = $productoIds->map(function ($productoId) use ($comprasAgrupadas, $ventasAgrupadas, $productos) {
            $productoId = (int) $productoId;
            $producto = $productos->get($productoId);
            if (! $producto) {
                return null;
            }

            $datosCompra = $comprasAgrupadas->get($productoId);
            $datosVenta = $ventasAgrupadas->get($productoId);

            $cantidadComprada = (float) ($datosCompra->total_cantidad ?? 0);
            $totalCompra = (float) ($datosCompra->total_monto ?? 0);
            $cantidadVendida = (float) ($datosVenta->total_cantidad ?? 0);
            $totalVenta = (float) ($datosVenta->total_monto ?? 0);

            $costoPromedio = $cantidadComprada > 0.00001
                ? $totalCompra / max($cantidadComprada, 0.00001)
                : (float) ($producto->precio_compra ?? 0);

            $costoVentas = $cantidadVendida * $costoPromedio;
            $ganancia = $totalVenta - $costoVentas;
            $margen = $totalVenta > 0.00001 ? ($ganancia / $totalVenta) * 100 : null;

            return [
                'producto' => $producto,
                'cantidad_comprada' => $cantidadComprada,
                'total_compra' => $totalCompra,
                'cantidad_vendida' => $cantidadVendida,
                'total_venta' => $totalVenta,
                'costo_promedio' => $costoPromedio,
                'costo_ventas' => $costoVentas,
                'ganancia' => $ganancia,
                'margen' => $margen,
            ];
        })->filter()->values();

        /** @var Collection<int, array<string, mixed>> $resumen */
        $totales = [
            'total_compra' => $resumen->sum('total_compra'),
            'total_venta' => $resumen->sum('total_venta'),
            'costo_ventas' => $resumen->sum('costo_ventas'),
            'ganancia' => $resumen->sum('ganancia'),
            'cantidad_vendida' => $resumen->sum('cantidad_vendida'),
            'cantidad_comprada' => $resumen->sum('cantidad_comprada'),
            'numero_ventas' => Venta::count(),
        ];

        return view('comercial.reportes.ganancias', [
            'resumen' => $resumen,
            'totales' => $totales,
        ]);
    }
}
