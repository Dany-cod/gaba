@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Detalle del producto</h1>
                <div class="d-flex gap-2">
                    @can('editar productos')
                        <a href="{{ route('inventarios.productos.edit', $producto) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    @endcan
                    <a href="{{ route('inventarios.productos.index') }}" class="btn btn-sm btn-link">Volver</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Nombre</h6>
                            <p class="fw-semibold mb-0">{{ $producto->nombre }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Código SKU</h6>
                            <p class="fw-semibold mb-0">{{ $producto->codigo_sku }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Categoría</h6>
                            <p class="fw-semibold mb-0">{{ optional($producto->categoria)->nombre ?? 'Sin categoría' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Unidad de medida</h6>
                            <p class="fw-semibold mb-0">{{ $producto->unidad_medida }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Stock mínimo</h6>
                            <p class="fw-semibold mb-0">{{ number_format($producto->stock_minimo, 2) }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Stock máximo</h6>
                            <p class="fw-semibold mb-0">{{ number_format($producto->stock_maximo, 2) }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Stock actual</h6>
                            <p class="fw-semibold mb-0">{{ number_format($producto->stock_actual, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Precio de compra</h6>
                            <p class="fw-semibold mb-0">${{ number_format($producto->precio_compra, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Precio de venta</h6>
                            <p class="fw-semibold mb-0">{{ $producto->precio_venta ? '$' . number_format($producto->precio_venta, 2) : 'No definido' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Control de lote</h6>
                            <span class="badge {{ $producto->requiere_lote ? 'bg-success' : 'bg-secondary' }}">
                                {{ $producto->requiere_lote ? 'Sí' : 'No' }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Control de serie</h6>
                            <span class="badge {{ $producto->requiere_serial ? 'bg-success' : 'bg-secondary' }}">
                                {{ $producto->requiere_serial ? 'Sí' : 'No' }}
                            </span>
                        </div>
                        <div class="col-12">
                            <h6 class="text-muted">Descripción</h6>
                            <p class="mb-0">{{ $producto->descripcion ?: 'Sin descripción registrada.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
