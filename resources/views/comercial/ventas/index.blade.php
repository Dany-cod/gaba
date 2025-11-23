@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Ventas registradas</h1>
        @can('crear ventas')
            <a href="{{ route('comercial.ventas.create') }}" class="btn btn-primary">Registrar venta</a>
        @endcan
    </div>

    <div class="card elevated-card border-0">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Almacén</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Costo unitario</th>
                        <th class="text-end">Precio unitario</th>
                        <th class="text-end">Total</th>
                        <th>Registrado por</th>
                        <th class="text-end">Recibo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td>{{ $venta->fecha_venta->format('d/m/Y') }}</td>
                            <td>{{ optional($venta->cliente)->nombre ?? 'Mostrador' }}</td>
                            <td>{{ $venta->producto->nombre }}</td>
                            <td>{{ optional($venta->categoria)->nombre ?? 'Sin categoría' }}</td>
                            <td>{{ $venta->almacen->nombre }}</td>
                            <td class="text-end">{{ number_format($venta->cantidad, 2) }}</td>
                            <td class="text-end">Q {{ number_format($venta->costo_unitario, 2) }}</td>
                            <td class="text-end">Q {{ number_format($venta->precio_unitario, 2) }}</td>
                            <td class="text-end">Q {{ number_format($venta->total, 2) }}</td>
                            <td>{{ optional($venta->usuario)->name ?? 'N/D' }}</td>
                            <td class="text-end">
                                <a href="{{ route('comercial.ventas.recibo', $venta) }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">
                                    Descargar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">No hay ventas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
