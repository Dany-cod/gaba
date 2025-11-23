@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Planillas</h1>
        @can('procesar planillas')
            <a href="{{ route('recursos-humanos.planillas.create') }}" class="btn btn-primary">Nueva planilla</a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Periodo</th>
                        <th>Estado</th>
                        <th>Total neto</th>
                        <th>Actualizado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($planillas as $planilla)
                        <tr>
                            <td>{{ $planilla->codigo }}</td>
                            <td>{{ $planilla->fecha_inicio_periodo->format('d/m/Y') }} - {{ $planilla->fecha_fin_periodo->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge text-bg-secondary text-uppercase">{{ $planilla->estado }}</span>
                            </td>
                            <td>{{ number_format($planilla->total_neto, 2) }}</td>
                            <td>{{ $planilla->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('recursos-humanos.planillas.show', $planilla) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Sin planillas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $planillas->links() }}
        </div>
    </div>
</div>
@endsection

