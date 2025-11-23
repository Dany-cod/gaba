@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Mis sueldos</h1>
            <p class="text-muted mb-0">Revisa los pagos recibidos en las distintas planillas donde has sido incluido.</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="anio" class="form-label">Año</label>
                    <select name="anio" id="anio" class="form-select">
                        <option value="">Todos</option>
                        @foreach($aniosDisponibles as $anio)
                            <option value="{{ $anio }}" @selected($anioSeleccionado === (int) $anio)>{{ $anio }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="estado" class="form-label">Estado de la planilla</label>
                    <select name="estado" id="estado" class="form-select">
                        <option value="">Todos</option>
                        @foreach(['borrador' => 'Borrador', 'procesada' => 'Procesada', 'pagada' => 'Pagada', 'anulada' => 'Anulada'] as $clave => $valor)
                            <option value="{{ $clave }}" @selected($estadoSeleccionado === $clave)>{{ $valor }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @php
            $resumenLabels = [
                'salario_base' => 'Salario base',
                'horas_extras' => 'Horas extras',
                'bonificaciones' => 'Bonificaciones',
                'viaticos' => 'Viaticos',
                'adelantos' => 'Adelantos',
                'deducciones' => 'Deducciones',
                'salario_neto' => 'Total neto',
            ];
        @endphp
        @foreach($resumenLabels as $campo => $etiqueta)
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h2 class="h4 mb-1">{{ number_format($totales[$campo] ?? 0, 2) }}</h2>
                        <p class="text-muted mb-0">{{ $etiqueta }}</p>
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
                        <th>Planilla</th>
                        <th>Periodo</th>
                        <th>Estado</th>
                        <th>Salario base</th>
                        <th>Horas extras</th>
                        <th>Bonificaciones</th>
                        <th>Viáticos</th>
                        <th>Adelantos</th>
                        <th>Deducciones</th>
                        <th>Salario neto</th>
                        <th>Fecha de pago</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detalles as $detalle)
                        <tr>
                            <td>
                                <a href="{{ route('recursos-humanos.planillas.show', $detalle->planilla) }}" class="text-decoration-none">
                                    {{ $detalle->planilla->codigo }}
                                </a>
                            </td>
                            <td>{{ $detalle->planilla->fecha_inicio_periodo->format('d/m/Y') }} - {{ $detalle->planilla->fecha_fin_periodo->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-secondary text-uppercase">{{ $detalle->planilla->estado }}</span></td>
                            <td>{{ number_format($detalle->salario_base, 2) }}</td>
                            <td>{{ number_format($detalle->horas_extras, 2) }}</td>
                            <td>{{ number_format($detalle->bonificaciones, 2) }}</td>
                            <td>{{ number_format($detalle->viaticos, 2) }}</td>
                            <td>{{ number_format($detalle->adelantos, 2) }}</td>
                            <td>{{ number_format($detalle->deducciones, 2) }}</td>
                            <td><strong>{{ number_format($detalle->salario_neto, 2) }}</strong></td>
                            <td>{{ optional($detalle->planilla->fecha_pago)->format('d/m/Y') ?? 'Pendiente' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">No se encontraron detalles de planilla para los filtros aplicados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($detalles->hasPages())
            <div class="card-footer">
                {{ $detalles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
