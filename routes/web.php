<?php

use App\Http\Controllers\Administracion\PermisoController;
use App\Http\Controllers\Administracion\RolController;
use App\Http\Controllers\Administracion\UsuarioController;
use App\Http\Controllers\Configuracion\InstitucionController;
use App\Http\Controllers\Clientes\ClienteController;
use App\Http\Controllers\Compras\CompraController;
use App\Http\Controllers\Compras\ProveedorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Inventarios\AlmacenController;
use App\Http\Controllers\Inventarios\InventarioController;
use App\Http\Controllers\Inventarios\MovimientoInventarioController;
use App\Http\Controllers\Inventarios\ProductoController;
use App\Http\Controllers\Inventarios\CategoriaProductoController;
use App\Http\Controllers\Reports\ReporteGananciasController;
use App\Http\Controllers\Reports\ReporteDashboardController;
use App\Http\Controllers\RecursosHumanos\AsistenciaController;
use App\Http\Controllers\RecursosHumanos\DepartamentoController;
use App\Http\Controllers\RecursosHumanos\EmpleadoController;
use App\Http\Controllers\RecursosHumanos\PlanillaDetalleController;
use App\Http\Controllers\RecursosHumanos\MisSolicitudesController;
use App\Http\Controllers\RecursosHumanos\PlanillaController;
use App\Http\Controllers\RecursosHumanos\PuestoController;
use App\Http\Controllers\RecursosHumanos\SolicitudAdelantoController;
use App\Http\Controllers\RecursosHumanos\SolicitudLicenciaController;
use App\Http\Controllers\Ventas\VentaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::match(['get', 'post', 'head'], '/', [WelcomeController::class, 'index'])->name('welcome');

// Ruta de depuración para comprobar el método HTTP que llega (útil para reproducir 405 bajo Apache)
Route::any('/__method_debug', function () {
    return response()->json(['method' => request()->method(), 'path' => request()->path()]);
});

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('mi-perfil', [PerfilController::class, 'show'])->name('perfil.show');
    Route::post('mi-perfil/actualizar-password', [PerfilController::class, 'actualizarPassword'])->name('perfil.actualizar-password');

    Route::prefix('recursos-humanos')->name('recursos-humanos.')->group(function () {
        Route::get('planillas/mis-detalles', [PlanillaController::class, 'misDetalles'])->name('planillas.mis-detalles');
        Route::get('solicitudes/mias', [MisSolicitudesController::class, 'index'])->name('solicitudes.mias');
        Route::get('asistencias/mis-registros', [AsistenciaController::class, 'misRegistros'])->name('asistencias.mis-registros');

        Route::resource('empleados', EmpleadoController::class)->except(['show']);
        Route::resource('asistencias', AsistenciaController::class)->only(['index', 'create', 'store']);
        Route::post('asistencias/{asistencia}/aprobar', [AsistenciaController::class, 'aprobar'])->name('asistencias.aprobar');

        Route::resource('departamentos', DepartamentoController::class)->except(['show']);
        Route::resource('puestos', PuestoController::class)->except(['show']);

        Route::resource('planillas', PlanillaController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('planillas/{planilla}/detalles', [PlanillaDetalleController::class, 'store'])->name('planillas.detalles.store');
        Route::put('planillas/{planilla}/detalles/{detalle}', [PlanillaDetalleController::class, 'update'])->name('planillas.detalles.update');
        Route::delete('planillas/{planilla}/detalles/{detalle}', [PlanillaDetalleController::class, 'destroy'])->name('planillas.detalles.destroy');
        Route::post('planillas/{planilla}/pagar', [PlanillaController::class, 'pagar'])->name('planillas.pagar');
        Route::post('planillas/{planilla}/anular', [PlanillaController::class, 'anular'])->name('planillas.anular');

        Route::get('solicitudes/licencias', [SolicitudLicenciaController::class, 'index'])->name('solicitudes.licencias.index');
        Route::get('solicitudes/licencias/crear', [SolicitudLicenciaController::class, 'create'])->name('solicitudes.licencias.create');
        Route::post('solicitudes/licencias', [SolicitudLicenciaController::class, 'store'])->name('solicitudes.licencias.store');
        Route::patch('solicitudes/licencias/{solicitud}', [SolicitudLicenciaController::class, 'actualizarEstado'])->name('solicitudes.licencias.actualizar');

        Route::get('solicitudes/adelantos', [SolicitudAdelantoController::class, 'index'])->name('solicitudes.adelantos.index');
        Route::get('solicitudes/adelantos/crear', [SolicitudAdelantoController::class, 'create'])->name('solicitudes.adelantos.create');
        Route::post('solicitudes/adelantos', [SolicitudAdelantoController::class, 'store'])->name('solicitudes.adelantos.store');
        Route::patch('solicitudes/adelantos/{solicitud}', [SolicitudAdelantoController::class, 'actualizarEstado'])->name('solicitudes.adelantos.actualizar');
    });

    Route::prefix('inventarios')->name('inventarios.')->group(function () {
        Route::resource('productos', ProductoController::class)->except(['show']);
        Route::resource('categorias', CategoriaProductoController::class)->except(['show']);
        Route::resource('almacenes', AlmacenController::class)->except(['show']);
        Route::get('existencias', [InventarioController::class, 'index'])->name('existencias.index');
        Route::get('existencias/{inventario}', [InventarioController::class, 'show'])->name('existencias.show');
        Route::resource('movimientos', MovimientoInventarioController::class)->only(['index', 'create', 'store']);
    });

    Route::prefix('comercial')->name('comercial.')->group(function () {
        Route::resource('proveedores', ProveedorController::class)->except(['show']);
        Route::resource('clientes', ClienteController::class)->except(['show']);
        Route::resource('compras', CompraController::class)->only(['index', 'create', 'store']);
        Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store']);
        Route::get('reportes/ganancias', [ReporteGananciasController::class, 'index'])->name('reportes.ganancias');
        Route::get('compras/{compra}/recibo', [CompraController::class, 'recibo'])->name('compras.recibo');
        Route::get('ventas/{venta}/recibo', [VentaController::class, 'recibo'])->name('ventas.recibo');
    });

    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('dashboard', [ReporteDashboardController::class, 'index'])->name('dashboard');
    });

    Route::prefix('administracion')->name('administracion.')->group(function () {
        Route::resource('roles', RolController::class)
            ->except(['show'])
            ->parameters(['roles' => 'rol']);

        Route::resource('permisos', PermisoController::class)
            ->except(['show'])
            ->parameters(['permisos' => 'permiso']);

        Route::get('usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('usuarios/{user}/reset-password', [UsuarioController::class, 'resetPassword'])->name('usuarios.reset-password');
        Route::post('usuarios/{user}/toggle-block', [UsuarioController::class, 'toggleBlock'])->name('usuarios.toggle-block');
    });

    Route::prefix('configuracion')->name('configuracion.')->group(function () {
        Route::get('institucion', [InstitucionController::class, 'edit'])->name('institucion.edit');
        Route::put('institucion', [InstitucionController::class, 'update'])->name('institucion.update');
    });
});
