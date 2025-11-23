@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Puestos de trabajo</h1>
        @can('crear puestos')
            <a href="{{ route('recursos-humanos.puestos.create') }}" class="btn btn-primary">Nuevo puesto</a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover table-sm">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Departamento</th>
                        <th>Tipo salario</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($puestos as $puesto)
                        <tr>
                            <td>{{ $puesto->codigo }}</td>
                            <td>{{ $puesto->nombre }}</td>
                            <td>{{ optional($puesto->departamento)->nombre }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $puesto->tipo_salario)) }}</td>
                            <td class="text-end">
                                @can('editar puestos')
                                    <a href="{{ route('recursos-humanos.puestos.edit', $puesto) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @endcan
                                @can('eliminar puestos')
                                    <form action="{{ route('recursos-humanos.puestos.destroy', $puesto) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No hay puestos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $puestos->links() }}
        </div>
    </div>
</div>
@endsection

