<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Compras\Compra;
use App\Models\Compras\Proveedor;
use App\Models\Inventarios\Producto;
use App\Models\Ventas\Venta;
use App\Models\Clientes\Cliente;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class ReporteDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:ver reportes']);
    }

    public function index(): View
    {
        $labels = [];
        $comprasPorMes = [];
        $ventasPorMes = [];
        $clientesPorMes = [];
        $proveedoresPorMes = [];

        $mesInicio = Carbon::now()->subMonths(5)->startOfMonth();
        $mesFin = Carbon::now()->startOfMonth();
        $mesCursor = $mesInicio->copy();

        while ($mesCursor <= $mesFin) {
            $labels[] = ucfirst($mesCursor->copy()->locale('es')->translatedFormat('M Y'));
            $clave = $mesCursor->format('Y-m');
            $comprasPorMes[$clave] = 0.0;
            $ventasPorMes[$clave] = 0.0;
            $clientesPorMes[$clave] = 0;
            $proveedoresPorMes[$clave] = 0;
            $mesCursor->addMonth();
        }

        $formatoFecha = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', fecha_compra)"
            : "DATE_FORMAT(fecha_compra, '%Y-%m')";

        Compra::selectRaw($formatoFecha . ' as periodo, SUM(total) as total')
            ->where('fecha_compra', '>=', $mesInicio)
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get()
            ->each(function ($registro) use (&$comprasPorMes) {
                $comprasPorMes[$registro->periodo] = (float) $registro->total;
            });

        $formatoFechaVentas = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', fecha_venta)"
            : "DATE_FORMAT(fecha_venta, '%Y-%m')";

        Venta::selectRaw($formatoFechaVentas . ' as periodo, SUM(total) as total')
            ->where('fecha_venta', '>=', $mesInicio)
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get()
            ->each(function ($registro) use (&$ventasPorMes) {
                $ventasPorMes[$registro->periodo] = (float) $registro->total;
            });

        $comprasSeries = [];
        $ventasSeries = [];

        foreach (array_keys($comprasPorMes) as $periodoClave) {
            $comprasSeries[] = round($comprasPorMes[$periodoClave], 2);
            $ventasSeries[] = round($ventasPorMes[$periodoClave], 2);
        }

        $topProductos = Venta::select('producto_id')
            ->selectRaw('SUM(cantidad) as cantidad_total')
            ->selectRaw('SUM(total) as total_ventas')
            ->with('producto:id,nombre')
            ->groupBy('producto_id')
            ->orderByDesc('total_ventas')
            ->limit(5)
            ->get()
            ->map(function ($venta) {
                return [
                    'nombre' => optional($venta->producto)->nombre ?? 'Producto eliminado',
                    'cantidad' => (float) $venta->cantidad_total,
                    'total' => (float) $venta->total_ventas,
                ];
            })->values();

        $productosStock = Producto::query()
            ->withSum('inventarios as stock_actual', 'cantidad_disponible')
            ->get();

        $conteoStock = [
            'bajo' => 0,
            'optimo' => 0,
            'alto' => 0,
        ];

        foreach ($productosStock as $producto) {
            $stockActual = (float) ($producto->stock_actual ?? 0);
            $stockMinimo = $producto->stock_minimo !== null ? (float) $producto->stock_minimo : null;
            $stockMaximo = $producto->stock_maximo !== null ? (float) $producto->stock_maximo : null;

            if ($stockMinimo !== null && $stockActual < $stockMinimo) {
                $conteoStock['bajo']++;
            } elseif ($stockMaximo !== null && $stockActual > $stockMaximo) {
                $conteoStock['alto']++;
            } else {
                $conteoStock['optimo']++;
            }
        }

        $ventasPorCategoria = Venta::selectRaw('categoria_id, SUM(total) as total_ventas')
            ->with('categoria:id,nombre')
            ->groupBy('categoria_id')
            ->orderByDesc('total_ventas')
            ->limit(6)
            ->get()
            ->map(function ($venta) {
                return [
                    'categoria' => optional($venta->categoria)->nombre ?? 'Sin categoría',
                    'total' => (float) $venta->total_ventas,
                ];
            })->values();

        $comprasPorCategoria = Compra::selectRaw('categoria_id, SUM(total) as total_compras')
            ->with('categoria:id,nombre')
            ->groupBy('categoria_id')
            ->orderByDesc('total_compras')
            ->limit(6)
            ->get()
            ->map(function ($compra) {
                return [
                    'categoria' => optional($compra->categoria)->nombre ?? 'Sin categoría',
                    'total' => (float) $compra->total_compras,
                ];
            })->values();

        $inicioMesActual = Carbon::now()->startOfMonth();
        $finMesActual = Carbon::now()->endOfMonth();

        $totalVentasMes = round((float) Venta::whereBetween('fecha_venta', [$inicioMesActual, $finMesActual])->sum('total'), 2);
        $totalComprasMes = round((float) Compra::whereBetween('fecha_compra', [$inicioMesActual, $finMesActual])->sum('total'), 2);
        $clientesRegistrados = Cliente::count();
        $proveedoresRegistrados = Proveedor::count();
        $ticketPromedio = round((float) Venta::avg('total'), 2);

        $formatoFechaRegistros = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        Cliente::selectRaw($formatoFechaRegistros . ' as periodo, COUNT(*) as total')
            ->where('created_at', '>=', $mesInicio)
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get()
            ->each(function ($registro) use (&$clientesPorMes) {
                if (array_key_exists($registro->periodo, $clientesPorMes)) {
                    $clientesPorMes[$registro->periodo] = (int) $registro->total;
                }
            });

        Proveedor::selectRaw($formatoFechaRegistros . ' as periodo, COUNT(*) as total')
            ->where('created_at', '>=', $mesInicio)
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get()
            ->each(function ($registro) use (&$proveedoresPorMes) {
                if (array_key_exists($registro->periodo, $proveedoresPorMes)) {
                    $proveedoresPorMes[$registro->periodo] = (int) $registro->total;
                }
            });

        $clientesSeries = [];
        $proveedoresSeries = [];

        foreach (array_keys($comprasPorMes) as $periodoClave) {
            $clientesSeries[] = (int) ($clientesPorMes[$periodoClave] ?? 0);
            $proveedoresSeries[] = (int) ($proveedoresPorMes[$periodoClave] ?? 0);
        }

        return view('reportes.dashboard', [
            'labels' => $labels,
            'comprasSeries' => array_values($comprasSeries),
            'ventasSeries' => array_values($ventasSeries),
            'clientesSeries' => array_values($clientesSeries),
            'proveedoresSeries' => array_values($proveedoresSeries),
            'topProductos' => $topProductos,
            'conteoStock' => $conteoStock,
            'ventasPorCategoria' => $ventasPorCategoria,
            'comprasPorCategoria' => $comprasPorCategoria,
            'totalVentasMes' => $totalVentasMes,
            'totalComprasMes' => $totalComprasMes,
            'clientesRegistrados' => $clientesRegistrados,
            'proveedoresRegistrados' => $proveedoresRegistrados,
            'ticketPromedio' => $ticketPromedio,
        ]);
    }
}
