@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Productos de limpieza</h1>
        @can('crear inventarios')
            <a href="{{ route('inventarios.productos.create') }}" class="btn btn-primary">Nuevo producto</a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Stock mínimo</th>
                        <th>Stock máximo</th>
                        <th>Precio compra</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                        <tr>
                            <td>{{ $producto->codigo_sku }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ optional($producto->categoria)->nombre ?? 'Sin categoría' }}</td>
                            <td>{{ optional($producto->proveedor)->nombre ?? 'Sin asignar' }}</td>
                            <td>{{ number_format($producto->stock_minimo, 2) }}</td>
                            <td>{{ number_format($producto->stock_maximo, 2) }}</td>
                            <td>{{ number_format($producto->precio_compra, 2) }}</td>
                            <td class="text-end">
                                @can('editar inventarios')
                                    <a href="{{ route('inventarios.productos.edit', $producto) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @endcan
                                @can('eliminar inventarios')
                                        <form action="{{ route('inventarios.productos.destroy', $producto) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">No hay productos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $productos->links() }}
        </div>
    </div>
</div>
@endsection

