@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Solicitudes de licencia</h1>
            <p class="text-muted mb-0">Revisa y gestiona las licencias solicitadas por el personal.</p>
        </div>
        <a href="{{ route('recursos-humanos.solicitudes.licencias.create') }}" class="btn btn-primary">Registrar nueva licencia</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach(['pendiente' => 'Pendiente', 'aprobada' => 'Aprobada', 'rechazada' => 'Rechazada'] as $clave => $texto)
                            <option value="{{ $clave }}" @selected($estadoSeleccionado === $clave)>{{ $texto }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tipo" class="form-label">Tipo de licencia</label>
                    <select id="tipo" name="tipo" class="form-select">
                        <option value="">Todos</option>
                        @foreach(['medica' => 'Medica', 'personal' => 'Personal', 'vacaciones' => 'Vacaciones', 'maternidad' => 'Maternidad', 'paternidad' => 'Paternidad', 'otro' => 'Otro'] as $clave => $texto)
                            <option value="{{ $clave }}" @selected($tipoSeleccionado === $clave)>{{ $texto }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-outline-primary">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach(['pendiente' => 'Pendientes', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas'] as $clave => $texto)
            <div class="col-sm-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h2 class="h4 mb-1">{{ $resumenEstados[$clave] ?? 0 }}</h2>
                        <p class="text-muted mb-0">{{ $texto }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Colaborador</th>
                        <th>Departamento</th>
                        <th>Puesto</th>
                        <th>Periodo</th>
                        <th>Tipo</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Observaciones</th>
                        <th>Fecha</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($solicitudes as $solicitud)
                        <tr>
                            <td>{{ $solicitud->empleado->apellidos }}, {{ $solicitud->empleado->nombres }}</td>
                            <td>{{ optional($solicitud->empleado->departamento)->nombre ?? 'Sin departamento' }}</td>
                            <td>{{ optional($solicitud->empleado->puesto)->nombre ?? 'Sin puesto' }}</td>
                            <td>{{ $solicitud->fecha_inicio->format('d/m/Y') }} - {{ $solicitud->fecha_fin->format('d/m/Y') }}</td>
                            <td class="text-uppercase">{{ $solicitud->tipo }}</td>
                            <td>{{ $solicitud->motivo }}</td>
                            <td><span class="badge text-bg-secondary text-uppercase">{{ $solicitud->estado }}</span></td>
                            <td>{{ $solicitud->observaciones ?: 'Sin observaciones' }}</td>
                            <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                            <td class="text-end">
                                @can('aprobar solicitudes_licencia')
                                    <form action="{{ route('recursos-humanos.solicitudes.licencias.actualizar', $solicitud) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="estado" value="aprobada">
                                        <button type="submit" class="btn btn-sm btn-success">Aprobar</button>
                                    </form>
                                    <form action="{{ route('recursos-humanos.solicitudes.licencias.actualizar', $solicitud) }}" method="POST" class="d-inline ms-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="estado" value="rechazada">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Rechazar</button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">No se encontraron solicitudes con los filtros aplicados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($solicitudes->hasPages())
            <div class="card-footer">
                {{ $solicitudes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

