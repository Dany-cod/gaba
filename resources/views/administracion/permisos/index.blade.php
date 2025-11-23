@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h4 mb-1">Permisos del sistema</h1>
                    <p class="text-muted mb-0">Gestiona los permisos disponibles que los roles pueden utilizar.</p>
                </div>
                @can('crear permisos')
                    <a href="{{ route('administracion.permisos.create') }}" class="btn btn-primary">
                        Crear permiso
                    </a>
                @endcan
            </div>

            <div class="card elevated-card border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th class="text-center">Guard</th>
                                    <th class="text-center">Asignado a roles</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($permisos as $permiso)
                                    <tr>
                                        <td>
                                            <strong>{{ $permiso->name }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $permiso->guard_name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info text-dark">{{ $permiso->roles->count() }}</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                @can('editar permisos')
                                                    <a href="{{ route('administracion.permisos.edit', $permiso) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                                @endcan
                                                @can('eliminar permisos')
                                                    <form action="{{ route('administracion.permisos.destroy', $permiso) }}" method="POST" class="swal-confirm">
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
                                        <td colspan="4" class="text-center py-4 text-muted">No hay permisos registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

