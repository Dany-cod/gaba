@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Departamentos</h1>
        @can('crear departamentos')
            <a href="{{ route('recursos-humanos.departamentos.create') }}" class="btn btn-primary">Nuevo departamento</a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Responsable</th>
                        <th>Actualizado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departamentos as $departamento)
                        <tr>
                            <td>{{ $departamento->codigo }}</td>
                            <td>{{ $departamento->nombre }}</td>
                            <td>{{ optional($departamento->responsable)->nombres ?? 'Sin asignar' }}</td>
                            <td>{{ $departamento->updated_at->format('d/m/Y') }}</td>
                            <td class="text-end">
                                @can('editar departamentos')
                                    <a href="{{ route('recursos-humanos.departamentos.edit', $departamento) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @endcan
                                @can('eliminar departamentos')
                                    <form action="{{ route('recursos-humanos.departamentos.destroy', $departamento) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No se registran departamentos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $departamentos->links() }}
        </div>
    </div>
</div>
@endsection
