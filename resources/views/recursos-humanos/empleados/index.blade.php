@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Personal registrado</h1>
        @can('crear empleados')
            <a href="{{ route('recursos-humanos.empleados.create') }}" class="btn btn-primary">
                Nuevo empleado
            </a>
        @endcan
    </div>

    <div class="card elevated-card">
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre completo</th>
                        <th>Departamento</th>
                        <th>Puesto</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empleados as $empleado)
                        <tr>
                            <td>{{ $empleado->codigo_empleado }}</td>
                            <td>{{ $empleado->apellidos }}, {{ $empleado->nombres }}</td>
                            <td>{{ optional($empleado->departamento)->nombre ?? 'Sin asignar' }}</td>
                            <td>{{ optional($empleado->puesto)->nombre ?? 'Sin asignar' }}</td>
                            <td>
                                <span class="badge text-bg-{{ $empleado->estado_laboral === 'activo' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($empleado->estado_laboral) }}
                                </span>
                            </td>
                            <td class="text-end">
                                @can('editar empleados')
                                    <a href="{{ route('recursos-humanos.empleados.edit', $empleado) }}" class="btn btn-sm btn-outline-primary">
                                        Editar
                                    </a>
                                @endcan
                                @can('eliminar empleados')
                                    <form action="{{ route('recursos-humanos.empleados.destroy', $empleado) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No hay empleados registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $empleados->links() }}
        </div>
    </div>
</div>
@endsection
