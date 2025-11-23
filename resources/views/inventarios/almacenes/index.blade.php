@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Almacenes</h1>
        @can('crear inventarios')
            <a href="{{ route('inventarios.almacenes.create') }}" class="btn btn-primary">Registrar almacén</a>
        @endcan
    </div>

    @if($errors->has('almacenes'))
        <div class="alert alert-danger">{{ $errors->first('almacenes') }}</div>
    @endif

    <div class="card elevated-card border-0">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Ubicación</th>
                        <th>Responsable</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($almacenes as $almacen)
                        <tr>
                            <td>{{ $almacen->codigo }}</td>
                            <td>{{ $almacen->nombre }}</td>
                            <td class="text-capitalize">{{ str_replace('_', ' ', $almacen->tipo) }}</td>
                            <td>{{ $almacen->ciudad ?? 'N/D' }}, {{ $almacen->departamento ?? 'N/D' }}</td>
                            <td>{{ optional($almacen->responsable)->nombre_completo ?? 'Sin asignar' }}</td>
                            <td class="text-end">
                                @can('editar inventarios')
                                    <a href="{{ route('inventarios.almacenes.edit', $almacen) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @endcan
                                @can('eliminar inventarios')
                                    <form action="{{ route('inventarios.almacenes.destroy', $almacen) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No hay almacenes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $almacenes->links() }}
        </div>
    </div>
</div>
@endsection

