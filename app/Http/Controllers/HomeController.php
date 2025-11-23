<?php

namespace App\Http\Controllers;

use App\Models\Compras\Compra;
use App\Models\Inventarios\AlertaInventario;
use App\Models\Inventarios\MovimientoInventario;
use App\Models\Inventarios\Producto;
use App\Models\Nomina\Planilla;
use App\Models\RecursosHumanos\Asistencia;
use App\Models\RecursosHumanos\Empleado;
use App\Models\Ventas\Venta;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     */
    public function index(): View
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $hoy = Carbon::today();

        $tarjetas = collect();

        if ($usuario->can('ver empleados')) {
            $tarjetas->push([
                'titulo' => 'Empleados activos',
                'valor' => Empleado::where('estado_laboral', 'activo')->count(),
                'descripcion' => 'Colaboradores con estado laboral activo.',
                'color' => 'primary',
                'icono' => 'bi bi-people-fill',
                'ruta' => Route::has('recursos-humanos.empleados.index') ? route('recursos-humanos.empleados.index') : null,
            ]);
        }

        if ($usuario->can('ver asistencias')) {
            $tarjetas->push([
                'titulo' => 'Asistencias de hoy',
                'valor' => Asistencia::whereDate('fecha', $hoy)->count(),
                'descripcion' => 'Registros de asistencia del día en curso.',
                'color' => 'success',
                'icono' => 'bi bi-clock-fill',
                'ruta' => Route::has('recursos-humanos.asistencias.index') ? route('recursos-humanos.asistencias.index') : null,
            ]);
        }

        if ($usuario->can('ver planillas')) {
            $tarjetas->push([
                'titulo' => 'Planillas pendientes',
                'valor' => Planilla::whereIn('estado', ['borrador', 'procesada'])->count(),
                'descripcion' => 'Procesos de nómina que requieren revisión o pago.',
                'color' => 'warning',
                'icono' => 'bi bi-cash-stack',
                'ruta' => Route::has('recursos-humanos.planillas.index') ? route('recursos-humanos.planillas.index') : null,
            ]);
        }

        if ($usuario->can('ver inventarios')) {
            $tarjetas->push([
                'titulo' => 'Productos registrados',
                'valor' => Producto::count(),
                'descripcion' => 'Catálogo total de productos en inventario.',
                'color' => 'info',
                'icono' => 'bi bi-box-seam-fill',
                'ruta' => Route::has('inventarios.productos.index') ? route('inventarios.productos.index') : null,
            ]);
        }

        if ($usuario->can('ver alertas')) {
            $tarjetas->push([
                'titulo' => 'Alertas activas',
                'valor' => AlertaInventario::where('activa', true)->count(),
                'descripcion' => 'Alertas preventivas configuradas en inventario.',
                'color' => 'danger',
                'icono' => 'bi bi-exclamation-triangle-fill',
                'ruta' => Route::has('inventarios.alertas.index') ? route('inventarios.alertas.index') : null,
            ]);
        }

        $inicioMes = $hoy->copy()->startOfMonth();
        $finMes = $hoy->copy()->endOfMonth();

        if ($usuario->can('ver compras')) {
            $tarjetas->push([
                'titulo' => 'Compras del mes',
                'valor' => Compra::whereBetween('fecha_compra', [$inicioMes, $finMes])->count(),
                'descripcion' => 'Compras registradas en el mes en curso.',
                'color' => 'secondary',
                'icono' => 'bi bi-cart-fill',
                'ruta' => Route::has('comercial.compras.index') ? route('comercial.compras.index') : null,
            ]);
        }

        if ($usuario->can('ver ventas')) {
            $tarjetas->push([
                'titulo' => 'Ventas del mes',
                'valor' => Venta::whereBetween('fecha_venta', [$inicioMes, $finMes])->count(),
                'descripcion' => 'Ventas generadas durante el mes actual.',
                'color' => 'warning',
                'icono' => 'bi bi-cash-coin',
                'ruta' => Route::has('comercial.ventas.index') ? route('comercial.ventas.index') : null,
            ]);
        }

        $productosCriticos = collect();
        if ($usuario->can('ver inventarios')) {
            $productosCriticos = Producto::query()
                ->withSum('inventarios as stock_actual', 'cantidad_disponible')
                ->get()
                ->filter(function (Producto $producto) {
                    $stockActual = (float) ($producto->stock_actual ?? 0);
                    return $producto->stock_minimo > 0 && $stockActual < (float) $producto->stock_minimo;
                })
                ->sortBy('stock_actual')
                ->take(5)
                ->values();
        }

        $asistenciasRecientes = collect();
        if ($usuario->can('ver asistencias')) {
            $asistenciasRecientes = Asistencia::with('empleado')
                ->whereDate('fecha', $hoy)
                ->latest('hora_entrada')
                ->limit(5)
                ->get();
        }

        $planillasRecientes = collect();
        if ($usuario->can('ver planillas')) {
            $planillasRecientes = Planilla::latest('fecha_fin_periodo')
                ->limit(5)
                ->get();
        }

        $movimientosRecientes = collect();
        if ($usuario->can('ver movimientos_inventario')) {
            $movimientosRecientes = MovimientoInventario::with(['producto', 'almacenOrigen', 'almacenDestino'])
                ->latest('fecha_movimiento')
                ->limit(5)
                ->get();
        }

        $comprasRecientes = collect();
        if ($usuario->can('ver compras')) {
            $comprasRecientes = Compra::with(['proveedor', 'producto', 'almacen'])
                ->latest('fecha_compra')
                ->limit(5)
                ->get();
        }

        $ventasRecientes = collect();
        if ($usuario->can('ver ventas')) {
            $ventasRecientes = Venta::with(['cliente', 'producto', 'almacen'])
                ->latest('fecha_venta')
                ->limit(5)
                ->get();
        }

        $roles = $usuario->getRoleNames();
        $permisosClave = collect([
            ['permiso' => 'ver empleados', 'texto' => 'Acceso a gestión de empleados'],
            ['permiso' => 'ver asistencias', 'texto' => 'Puede revisar las asistencias diarias'],
            ['permiso' => 'ver planillas', 'texto' => 'Visualizar procesos de nómina'],
            ['permiso' => 'ver inventarios', 'texto' => 'Consultar inventario general'],
            ['permiso' => 'ver movimientos_inventario', 'texto' => 'Ver movimientos de inventario'],
            ['permiso' => 'ver compras', 'texto' => 'Consultar compras registradas'],
            ['permiso' => 'ver ventas', 'texto' => 'Revisar ventas generadas'],
            ['permiso' => 'ver clientes', 'texto' => 'Acceso a información de clientes'],
            ['permiso' => 'ver reportes_financieros', 'texto' => 'Visualizar reportes de ganancias'],
            ['permiso' => 'ver reportes', 'texto' => 'Puede generar reportes'],
            ['permiso' => 'ver usuarios', 'texto' => 'Administración de cuentas de usuario'],
            ['permiso' => 'ver roles', 'texto' => 'Gestiona los roles del sistema'],
            ['permiso' => 'ver permisos', 'texto' => 'Gestiona los permisos disponibles'],
        ])->map(function (array $detalle) use ($usuario) {
            return array_merge($detalle, [
                'autorizado' => $usuario->can($detalle['permiso']),
            ]);
        });

        return view('home', [
            'usuario' => $usuario,
            'tarjetas' => $tarjetas,
            'productosCriticos' => $productosCriticos,
            'asistenciasRecientes' => $asistenciasRecientes,
            'planillasRecientes' => $planillasRecientes,
            'movimientosRecientes' => $movimientosRecientes,
            'comprasRecientes' => $comprasRecientes,
            'ventasRecientes' => $ventasRecientes,
            'roles' => $roles,
            'permisosClave' => $permisosClave,
        ]);
    }
}
