@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Proveedores</h1>
        @can('crear proveedores')
            <a href="{{ route('comercial.proveedores.create') }}" class="btn btn-primary">Nuevo proveedor</a>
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
                    @forelse($proveedores as $proveedor)
                        <tr>
                            <td>{{ $proveedor->nombre }}</td>
                            <td>{{ $proveedor->nit ?? 'N/D' }}</td>
                            <td>{{ $proveedor->contacto ?? 'N/D' }}</td>
                            <td>{{ $proveedor->telefono ?? $proveedor->telefono_contacto ?? 'N/D' }}</td>
                            <td>{{ $proveedor->correo_electronico ?? 'N/D' }}</td>
                            <td>
                                <span class="badge bg-{{ $proveedor->estado === 'activo' ? 'success' : 'secondary' }}">{{ ucfirst($proveedor->estado) }}</span>
                            </td>
                            <td class="text-end">
                                @can('editar proveedores')
                                    <a href="{{ route('comercial.proveedores.edit', $proveedor) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @endcan
                                @can('eliminar proveedores')
                                    <form action="{{ route('comercial.proveedores.destroy', $proveedor) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No hay proveedores registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $proveedores->links() }}
        </div>
    </div>
</div>
@endsection
