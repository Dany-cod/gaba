@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Control de asistencias</h1>
        <form method="GET" class="d-flex align-items-center">
            <input type="date" name="fecha" value="{{ $filtroFecha }}" class="form-control me-2" onchange="this.form.submit()">
            @can('registrar asistencias')
                <a href="{{ route('recursos-humanos.asistencias.create') }}" class="btn btn-primary">Registrar asistencia</a>
            @endcan
        </form>
    </div>

    <div class="card elevated-card">
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Empleado</th>
                        <th>Turno</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Estatus</th>
                        <th>Registrado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @if($asistencias->isNotEmpty())
                        @foreach($asistencias as $asistencia)
                        <tr>
                            <td>{{ $asistencia->empleado->apellidos }}, {{ $asistencia->empleado->nombres }}</td>
                            <td>{{ optional($asistencia->turno)->nombre ?? 'N/A' }}</td>
                            <td>{{ $asistencia->hora_entrada ?? '—' }}</td>
                            <td>{{ $asistencia->hora_salida ?? '—' }}</td>
                            <td>
                                <span class="badge text-bg-secondary text-uppercase">{{ $asistencia->estatus }}</span>
                            </td>
                            <td>{{ $asistencia->created_at->format('H:i') }}</td>
                            <td class="text-end">
                                @if(!$asistencia->aprobada && auth()->user()->can('aprobar asistencias'))
                                    <form action="{{ route('recursos-humanos.asistencias.aprobar', $asistencia) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">Aprobar</button>
                                    </form>
                                @else
                                    <span class="badge text-bg-success">Aprobada</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @else
                        {{-- Cuando no hay filas, DataTables mostrará un mensaje de "Sin datos" por defecto. --}}
                    @endif
                </tbody>
            </table>
            {{ $asistencias->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection

