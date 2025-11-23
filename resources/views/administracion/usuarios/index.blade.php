@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-1">Gestión de usuarios</h1>
                    <p class="text-muted mb-0">Restaura contraseñas o bloquea el acceso a las cuentas del sistema.</p>
                </div>
            </div>

            @if($errors->has('usuarios'))
                <div class="alert alert-danger">{{ $errors->first('usuarios') }}</div>
            @endif

            <div class="card elevated-card border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Roles</th>
                                    <th class="text-center">Estado</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usuarios as $usuario)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $usuario->name }}</div>
                                            @if($usuario->empleado)
                                                <small class="text-muted">Empleado: {{ $usuario->empleado->codigo_empleado }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $usuario->email }}</td>
                                        <td>
                                            @forelse($usuario->roles as $rol)
                                                <span class="badge bg-primary me-1">{{ ucfirst($rol->name) }}</span>
                                            @empty
                                                <span class="badge bg-secondary">Sin rol</span>
                                            @endforelse
                                        </td>
                                        <td class="text-center">
                                            @if($usuario->is_blocked)
                                                <span class="badge bg-danger">Bloqueado</span>
                                            @else
                                                <span class="badge bg-success">Activo</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-2">
                                                <form method="POST" action="{{ route('administracion.usuarios.reset-password', $usuario) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary" @disabled($usuario->id === auth()->id())>
                                                        Restablecer contraseña
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('administracion.usuarios.toggle-block', $usuario) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ $usuario->is_blocked ? 'btn-outline-success' : 'btn-outline-danger' }}" @disabled($usuario->id === auth()->id())>
                                                        {{ $usuario->is_blocked ? 'Habilitar acceso' : 'Bloquear acceso' }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No hay usuarios registrados en el sistema.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($usuarios instanceof \Illuminate\Contracts\Pagination\Paginator)
                    <div class="card-footer bg-white">
                        {{ $usuarios->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
