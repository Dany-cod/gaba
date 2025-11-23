@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h4 mb-1">Roles de usuario</h1>
                    <p class="text-muted mb-0">Administra los roles, sus permisos asociados y la cantidad de usuarios asignados.</p>
                </div>
                @can('crear roles')
                    <a href="{{ route('administracion.roles.create') }}" class="btn btn-primary">
                        Crear rol
                    </a>
                @endcan
            </div>

            <div class="card elevated-card border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th class="text-center">Permisos</th>
                                    <th class="text-center">Usuarios</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $rol)
                                    <tr>
                                        <td>
                                            <strong>{{ ucfirst($rol->name) }}</strong>
                                            <div class="small text-muted">Guard: {{ $rol->guard_name }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info text-dark">{{ $rol->permissions->count() }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $rol->users_count ?? 0 }}</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                @can('editar roles')
                                                    <a href="{{ route('administracion.roles.edit', $rol) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                                @endcan
                                                @can('eliminar roles')
                                                    <form action="{{ route('administracion.roles.destroy', $rol) }}" method="POST" class="swal-confirm">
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
                                        <td colspan="4" class="text-center py-4 text-muted">No hay roles registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if(method_exists($roles, 'links'))
                    <div class="card-footer bg-white">
                        {{ $roles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
