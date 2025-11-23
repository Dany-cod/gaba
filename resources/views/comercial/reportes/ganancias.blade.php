@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Reporte de ganancias</h1>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Ingresos</h2>
                    <p class="h4 mb-0">Q {{ number_format($totales['total_venta'], 2) }}</p>
                    <small class="text-muted">Ventas registradas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Costo</h2>
                    <p class="h4 mb-0">Q {{ number_format($totales['costo_ventas'], 2) }}</p>
                    <small class="text-muted">Costo asociado a ventas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Ganancia</h2>
                    <p class="h4 mb-0">Q {{ number_format($totales['ganancia'], 2) }}</p>
                    <small class="text-muted">Resultado contable</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Ventas realizadas</h2>
                    <p class="h4 mb-0">{{ number_format($totales['numero_ventas']) }}</p>
                    <small class="text-muted">Transacciones registradas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card elevated-card border-0">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th class="text-end">Cantidad comprada</th>
                        <th class="text-end">Cantidad vendida</th>
                        <th class="text-end">Ingresos</th>
                        <th class="text-end">Costo estimado</th>
                        <th class="text-end">Ganancia</th>
                        <th class="text-end">Margen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resumen as $fila)
                        <tr>
                            <td>{{ $fila['producto']->nombre }}</td>
                            <td>{{ optional($fila['producto']->categoria)->nombre ?? 'Sin categoría' }}</td>
                            <td class="text-end">{{ number_format($fila['cantidad_comprada'], 2) }}</td>
                            <td class="text-end">{{ number_format($fila['cantidad_vendida'], 2) }}</td>
                            <td class="text-end">Q {{ number_format($fila['total_venta'], 2) }}</td>
                            <td class="text-end">Q {{ number_format($fila['costo_ventas'], 2) }}</td>
                            <td class="text-end">Q {{ number_format($fila['ganancia'], 2) }}</td>
                            <td class="text-end">
                                @if(!is_null($fila['margen']))
                                    {{ number_format($fila['margen'], 2) }} %
                                @else
                                    N/D
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">Aún no hay información disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
