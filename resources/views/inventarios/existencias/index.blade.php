@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Inventario de productos</h1>
            <p class="text-muted mb-0">Existencias calculadas automáticamente a partir de compras y ventas registradas.</p>
        </div>
    </div>

    @if($productosConAlerta > 0)
        <div class="alert alert-warning" role="alert">
            <strong>Atención:</strong> Hay {{ $productosConAlerta }} producto{{ $productosConAlerta === 1 ? '' : 's' }} con stock por debajo del mínimo configurado.
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="q" class="form-label">Buscar producto</label>
                    <input type="search" id="q" name="q" value="{{ $busqueda }}" class="form-control" placeholder="Nombre o SKU">
                </div>
                <div class="col-12 col-md-5 col-lg-4">
                    <label for="almacen_id" class="form-label">Filtrar por almacén</label>
                    <select id="almacen_id" name="almacen_id" class="form-select">
                        <option value="">Todos los almacenes</option>
                        @foreach($almacenes as $almacen)
                            <option value="{{ $almacen->id }}" {{ (int) $almacenSeleccionado === $almacen->id ? 'selected' : '' }}>
                                {{ $almacen->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    @if($busqueda || $almacenSeleccionado)
                        <a href="{{ route('inventarios.existencias.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
                            Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoria</th>
                        <th>Proveedor</th>
                        <th class="text-end">Disponible</th>
                        <th class="text-end">Comprometido</th>
                        <th class="text-end">Reservado</th>
                        <th class="text-end">Dañado</th>
                        <th class="text-end">Stock mínimo</th>
                        <th class="text-end">Stock máximo</th>
                        <th>Estado</th>
                        <th>Actualizado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                        @php
                            $stockMinimo = $producto->stock_minimo !== null ? number_format((float) $producto->stock_minimo, 2) : 'N/D';
                            $stockMaximo = $producto->stock_maximo !== null ? number_format((float) $producto->stock_maximo, 2) : 'N/D';
                            $actualizado = $producto->ultima_actualizacion_stock ? $producto->ultima_actualizacion_stock->format('d/m/Y H:i') : 'Sin movimientos';
                            $estadoBadge = match($producto->stock_estado) {
                                'bajo' => ['text' => 'Stock bajo', 'class' => 'bg-danger'],
                                'alto' => ['text' => 'Sobre stock', 'class' => 'bg-info text-dark'],
                                default => ['text' => 'Óptimo', 'class' => 'bg-success'],
                            };
                        @endphp
                        <tr class="{{ $producto->stock_alerta ? 'table-warning' : '' }}">
                            <td>
                                <span class="fw-semibold">{{ $producto->nombre }}</span>
                                <div class="text-muted small">SKU: {{ $producto->codigo_sku ?? 'N/D' }}</div>
                            </td>
                            <td>{{ optional($producto->categoria)->nombre ?? 'Sin categoría' }}</td>
                            <td>{{ optional($producto->proveedor)->nombre ?? 'N/D' }}</td>
                            <td class="text-end">{{ number_format($producto->stock_disponible_total, 2) }}</td>
                            <td class="text-end">{{ number_format($producto->stock_comprometido_total, 2) }}</td>
                            <td class="text-end">{{ number_format($producto->stock_reservado_total, 2) }}</td>
                            <td class="text-end">{{ number_format($producto->stock_danado_total, 2) }}</td>
                            <td class="text-end">{{ $stockMinimo }}</td>
                            <td class="text-end">{{ $stockMaximo }}</td>
                            <td>
                                <span class="badge {{ $estadoBadge['class'] }}">{{ $estadoBadge['text'] }}</span>
                                @if($producto->stock_alerta && $producto->stock_minimo !== null)
                                    <div class="text-danger small">Faltan {{ number_format(max((float) $producto->stock_minimo - $producto->stock_disponible_total, 0), 2) }} para cubrir el mínimo.</div>
                                @elseif($producto->stock_sobre_maximo && $producto->stock_maximo !== null)
                                    <div class="text-info small">Excede en {{ number_format($producto->stock_disponible_total - (float) $producto->stock_maximo, 2) }} el máximo.</div>
                                @endif
                            </td>
                            <td>{{ $actualizado }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">No se encontraron productos para los filtros seleccionados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
