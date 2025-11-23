@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Compras registradas</h1>
        @can('crear compras')
            <a href="{{ route('comercial.compras.create') }}" class="btn btn-primary">Registrar compra</a>
        @endcan
    </div>

    <div class="card elevated-card border-0">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Proveedor</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Almacén</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Precio unitario</th>
                        <th class="text-end">Total</th>
                        <th>Registrado por</th>
                        <th class="text-end">Recibo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $compra)
                        <tr>
                            <td>{{ $compra->fecha_compra->format('d/m/Y') }}</td>
                            <td>{{ optional($compra->proveedor)->nombre ?? 'N/D' }}</td>
                            <td>{{ $compra->producto->nombre }}</td>
                            <td>{{ optional($compra->categoria)->nombre ?? 'Sin categoría' }}</td>
                            <td>{{ $compra->almacen->nombre }}</td>
                            <td class="text-end">{{ number_format($compra->cantidad, 2) }}</td>
                            <td class="text-end">Q {{ number_format($compra->precio_unitario, 2) }}</td>
                            <td class="text-end">Q {{ number_format($compra->total, 2) }}</td>
                            <td>{{ optional($compra->usuario)->name ?? 'N/D' }}</td>
                            <td class="text-end">
                                <a href="{{ route('comercial.compras.recibo', $compra) }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">
                                    Descargar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">No hay compras registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
