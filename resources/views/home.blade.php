@extends('layouts.app')

@section('content')
<div class="row g-3">
    <div class="col-12">
        <div class="card border-0 bg-light shadow-sm">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div>
                    <h1 class="h3 mb-1">Hola, {{ $usuario->name ?? 'Usuario' }}</h1>
                    <p class="text-muted mb-0">Este es el panel general del sistema GABA LTDA.</p>
                </div>
                <div class="mt-3 mt-md-0 text-md-end">
                    @forelse($roles as $rol)
                        <span class="badge bg-primary text-white me-1">{{ ucfirst($rol) }}</span>
                    @empty
                        <span class="badge bg-secondary text-white">Sin rol asignado</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if(!empty($menuLateral))
        <div class="col-12 d-xl-none">
            <div class="alert alert-light border d-flex align-items-center">
                <span class="me-2" aria-hidden="true">&#9432;</span>
                <span>Usa el botón "Menú principal" para navegar entre módulos.</span>
            </div>
        </div>
    @endif

    @forelse($tarjetas as $tarjeta)
        <div class="col-sm-6 col-xl-4 col-xxl-3">
            <a @if($tarjeta['ruta']) href="{{ $tarjeta['ruta'] }}" @endif class="text-decoration-none text-reset">
                <div class="card shadow-sm border-0 h-100 dashboard-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <i class="{{ $tarjeta['icono'] }} fs-1 text-primary" aria-hidden="true"></i>
                            <span class="badge bg-{{ $tarjeta['color'] }} text-uppercase">{{ $tarjeta['titulo'] }}</span>
                        </div>
                        <h2 class="display-6 fw-semibold">{{ number_format($tarjeta['valor']) }}</h2>
                        <p class="text-muted mb-0">{{ $tarjeta['descripcion'] }}</p>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border">No tienes módulos habilitados para visualizar. Solicita permisos al administrador.</div>
        </div>
    @endforelse

    @if($productosCriticos->isNotEmpty() || $asistenciasRecientes->isNotEmpty())
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 mb-0">Productos con stock crítico</h2>
                        <small class="text-muted">Comparación del stock disponible frente al mínimo definido.</small>
                    </div>
                    <span class="badge bg-danger text-white">Inventario</span>
                </div>
                <div class="card-body p-0">
                    @if($productosCriticos->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">No hay alertas de stock mínimo en este momento.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Producto</th>
                                        <th class="text-end">Stock actual</th>
                                        <th class="text-end">Stock mínimo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($productosCriticos as $producto)
                                        <tr>
                                            <td>{{ $producto->nombre }}</td>
                                            <td class="text-end text-danger fw-semibold">{{ number_format((float) ($producto->stock_actual ?? 0), 2) }}</td>
                                            <td class="text-end">{{ number_format((float) $producto->stock_minimo, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 mb-0">Asistencias del día</h2>
                        <small class="text-muted">Últimos registros marcados el {{ now()->format('d/m/Y') }}.</small>
                    </div>
                    <span class="badge bg-success text-white">RRHH</span>
                </div>
                <div class="card-body p-0">
                    @if($asistenciasRecientes->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">Todavía no se han registrado asistencias hoy.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Colaborador</th>
                                        <th>Estado</th>
                                        <th class="text-end">Entrada</th>
                                        <th class="text-end">Salida</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($asistenciasRecientes as $asistencia)
                                        <tr>
                                            <td>{{ optional($asistencia->empleado)->nombres }} {{ optional($asistencia->empleado)->apellidos }}</td>
                                            <td>
                                                @php
                                                    $estadoColor = $asistencia->estatus === 'presente'
                                                        ? 'success'
                                                        : ($asistencia->estatus === 'ausente' ? 'danger' : 'warning');
                                                    $estadoText = $estadoColor === 'warning' ? 'text-dark' : 'text-white';
                                                @endphp
                                                <span class="badge bg-{{ $estadoColor }} {{ $estadoText }} text-capitalize">
                                                    {{ $asistencia->estatus }}
                                                </span>
                                            </td>
                                            <td class="text-end">{{ $asistencia->hora_entrada ? $asistencia->hora_entrada->format('H:i') : '—' }}</td>
                                            <td class="text-end">{{ $asistencia->hora_salida ? $asistencia->hora_salida->format('H:i') : '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if($planillasRecientes->isNotEmpty() || $comprasRecientes->isNotEmpty() || $ventasRecientes->isNotEmpty())
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 mb-0">Planillas recientes</h2>
                        <small class="text-muted">Últimos cinco procesos registrados.</small>
                    </div>
                    <span class="badge bg-warning text-dark">Nómina</span>
                </div>
                <div class="card-body p-0">
                    @if($planillasRecientes->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">No hay planillas registradas recientemente.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Periodo</th>
                                        <th class="text-end">Estado</th>
                                        <th class="text-end">Total neto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($planillasRecientes as $planilla)
                                        <tr>
                                            <td>{{ $planilla->codigo }}</td>
                                            <td>
                                                {{ optional($planilla->fecha_inicio_periodo)->format('d/m/Y') }}
                                                -
                                                {{ optional($planilla->fecha_fin_periodo)->format('d/m/Y') }}
                                            </td>
                                            <td class="text-end">
                                                @php
                                                    $planillaColor = $planilla->estado === 'pagada'
                                                        ? 'success'
                                                        : ($planilla->estado === 'borrador' ? 'secondary' : ($planilla->estado === 'procesada' ? 'info' : 'danger'));
                                                    $planillaText = in_array($planillaColor, ['secondary', 'warning']) ? 'text-dark' : 'text-white';
                                                @endphp
                                                <span class="badge bg-{{ $planillaColor }} {{ $planillaText }}">
                                                    {{ ucfirst($planilla->estado) }}
                                                </span>
                                            </td>
                                            <td class="text-end">${{ number_format((float) $planilla->total_neto, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 mb-0">Compras recientes</h2>
                        <small class="text-muted">Últimos registros de ingreso al inventario.</small>
                    </div>
                    <span class="badge bg-secondary text-white">Compras</span>
                </div>
                <div class="card-body p-0">
                    @if($comprasRecientes->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">No se han registrado compras recientemente.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Proveedor</th>
                                        <th>Producto</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($comprasRecientes as $compra)
                                        <tr>
                                            <td>{{ optional($compra->fecha_compra)->format('d/m/Y') }}</td>
                                            <td>{{ optional($compra->proveedor)->nombre ?? 'N/D' }}</td>
                                            <td>{{ optional($compra->producto)->nombre }}</td>
                                            <td class="text-end">Q {{ number_format((float) $compra->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 mb-0">Ventas recientes</h2>
                        <small class="text-muted">Transacciones de salida más recientes.</small>
                    </div>
                    <span class="badge bg-warning text-dark">Ventas</span>
                </div>
                <div class="card-body p-0">
                    @if($ventasRecientes->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">Todavía no se han registrado ventas recientes.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Cliente</th>
                                        <th>Producto</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ventasRecientes as $venta)
                                        <tr>
                                            <td>{{ optional($venta->fecha_venta)->format('d/m/Y') }}</td>
                                            <td>{{ optional($venta->cliente)->nombre ?? 'Mostrador' }}</td>
                                            <td>{{ optional($venta->producto)->nombre }}</td>
                                            <td class="text-end">Q {{ number_format((float) $venta->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if($movimientosRecientes->isNotEmpty() || $permisosClave->isNotEmpty())
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h5 mb-0">Movimientos de inventario</h2>
                        <small class="text-muted">Los cinco movimientos más recientes registrados.</small>
                    </div>
                    <span class="badge bg-info text-dark">Logística</span>
                </div>
                <div class="card-body p-0">
                    @if($movimientosRecientes->isEmpty())
                        <p class="text-center text-muted py-4 mb-0">No hay movimientos registrados en las últimas horas.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Producto</th>
                                        <th>Tipo</th>
                                        <th class="text-end">Cantidad</th>
                                        <th class="text-end">Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($movimientosRecientes as $movimiento)
                                        <tr>
                                            <td>{{ optional($movimiento->producto)->nombre }}</td>
                                            <td class="text-capitalize">{{ str_replace('_', ' ', $movimiento->tipo_movimiento) }}</td>
                                            <td class="text-end">{{ number_format((float) $movimiento->cantidad, 2) }}</td>
                                            <td class="text-end">{{ optional($movimiento->fecha_movimiento)->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-transparent">
                    <h2 class="h5 mb-0">Mapa de permisos</h2>
                    <small class="text-muted">Estado de los permisos clave asociados a tu usuario.</small>
                </div>
                <div class="card-body">
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        @foreach($permisosClave as $permiso)
                            <div class="col">
                                <div class="border rounded p-3 h-100 {{ $permiso['autorizado'] ? 'border-success bg-light' : 'border-secondary bg-white' }}">
                                    <p class="mb-1 fw-semibold">{{ ucfirst($permiso['permiso']) }}</p>
                                    <p class="text-muted mb-2 small">{{ $permiso['texto'] }}</p>
                                    <span class="badge {{ $permiso['autorizado'] ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $permiso['autorizado'] ? 'Autorizado' : 'No autorizado' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
