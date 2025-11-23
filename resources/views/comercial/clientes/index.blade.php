@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Clientes empresariales</h1>
        @can('crear clientes')
            <a href="{{ route('comercial.clientes.create') }}" class="btn btn-primary">Nuevo cliente</a>
        @endcan
    </div>

    <div class="card elevated-card border-0">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm align-middle">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>NIT</th>
                        <th>Contacto</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                        <tr>
                            <td>{{ $cliente->nombre }}</td>
                            <td>{{ $cliente->nit ?? 'N/D' }}</td>
                            <td>{{ $cliente->nombre_contacto ?? 'N/D' }}</td>
                            <td>{{ $cliente->telefono ?? $cliente->telefono_contacto ?? 'N/D' }}</td>
                            <td>{{ $cliente->correo_electronico ?? 'N/D' }}</td>
                            <td>
                                <span class="badge bg-{{ $cliente->estado === 'activo' ? 'success' : 'secondary' }}">{{ ucfirst($cliente->estado) }}</span>
                            </td>
                            <td class="text-end">
                                @can('editar clientes')
                                    <a href="{{ route('comercial.clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @endcan
                                @can('eliminar clientes')
                                    <form action="{{ route('comercial.clientes.destroy', $cliente) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No hay clientes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $clientes->links() }}
        </div>
    </div>
</div>
@endsection

