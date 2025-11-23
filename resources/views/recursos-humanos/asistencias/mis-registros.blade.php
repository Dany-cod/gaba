@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Mis asistencias</h1>
            <p class="text-muted mb-0">Consulta tus registros de asistencia filtrando por rango de fechas y estatus.</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="desde" class="form-label">Desde</label>
                    <input type="date" id="desde" name="desde" class="form-control" value="{{ $desde }}">
                </div>
                <div class="col-md-3">
                    <label for="hasta" class="form-label">Hasta</label>
                    <input type="date" id="hasta" name="hasta" class="form-control" value="{{ $hasta }}">
                </div>
                <div class="col-md-3">
                    <label for="estatus" class="form-label">Estatus</label>
                    <select id="estatus" name="estatus" class="form-select">
                        <option value="">Todos</option>
                        @foreach(['puntual' => 'Puntual', 'retraso' => 'Retraso', 'falta' => 'Falta', 'vacaciones' => 'Vacaciones', 'licencia' => 'Licencia'] as $clave => $etiqueta)
                            <option value="{{ $clave }}" @selected($estatusSeleccionado === $clave)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @php
            $estatusLabels = [
                'puntual' => 'success',
                'retraso' => 'warning',
                'falta' => 'danger',
                'vacaciones' => 'info',
                'licencia' => 'secondary',
            ];
        @endphp
        @foreach($estatusLabels as $estatus => $color)
            <div class="col-sm-6 col-lg-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h2 class="h4 mb-1">{{ $resumenPorEstatus[$estatus] ?? 0 }}</h2>
                        <span class="badge text-bg-{{ $color }} text-uppercase">{{ $estatus }}</span>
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
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Turno</th>
                        <th>Estatus</th>
                        <th>Aprobada</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asistencias as $registro)
                        <tr>
                            <td>{{ $registro->fecha->format('d/m/Y') }}</td>
                            <td>{{ optional($registro->hora_entrada)->format('H:i') ?? 'N/A' }}</td>
                            <td>{{ optional($registro->hora_salida)->format('H:i') ?? 'N/A' }}</td>
                            <td>{{ optional($registro->turno)->nombre ?? 'Sin turno' }}</td>
                            <td>
                                <span class="badge text-bg-dark text-uppercase">{{ $registro->estatus }}</span>
                            </td>
                            <td>
                                @if($registro->aprobada)
                                    <span class="badge text-bg-success">Sí</span>
                                @else
                                    <span class="badge text-bg-secondary">Pendiente</span>
                                @endif
                            </td>
                            <td>{{ $registro->observaciones ? \Illuminate\Support\Str::limit($registro->observaciones, 50) : 'Sin observaciones' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No se encontraron registros para el criterio seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($asistencias->hasPages())
            <div class="card-footer">
                {{ $asistencias->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
