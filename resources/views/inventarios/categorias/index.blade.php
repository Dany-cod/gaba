@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-1">Categorías de productos</h1>
                    <p class="text-muted mb-0">Organiza el catálogo para facilitar la clasificación de inventario.</p>
                </div>
                @can('crear inventarios')
                    <a href="{{ route('inventarios.categorias.create') }}" class="btn btn-primary">Nueva categoría</a>
                @endcan
            </div>

            <div class="card elevated-card border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Código</th>
                                    <th>Descripción</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categorias as $categoria)
                                    <tr>
                                        <td class="fw-semibold">{{ $categoria->nombre }}</td>
                                        <td><span class="badge bg-secondary">{{ $categoria->codigo }}</span></td>
                                        <td>{{ $categoria->descripcion ?: '—' }}</td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-2">
                                                @can('editar inventarios')
                                                    <a href="{{ route('inventarios.categorias.edit', $categoria) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                                @endcan
                                                @can('eliminar inventarios')
                                                    <form method="POST" action="{{ route('inventarios.categorias.destroy', $categoria) }}" class="swal-confirm">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No hay categorías registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($categorias instanceof \Illuminate\Contracts\Pagination\Paginator)
                    <div class="card-footer bg-white">
                        {{ $categorias->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

