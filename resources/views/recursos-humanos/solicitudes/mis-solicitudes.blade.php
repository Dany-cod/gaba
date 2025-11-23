@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Mis solicitudes</h1>
            <p class="text-muted mb-0">Consulta el estado de tus licencias y adelantos registrados.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('recursos-humanos.solicitudes.licencias.create') }}" class="btn btn-outline-primary">Solicitar licencia</a>
            <a href="{{ route('recursos-humanos.solicitudes.adelantos.create') }}" class="btn btn-outline-success">Solicitar adelanto</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Licencias</span>
                    <span class="badge text-bg-secondary">{{ $licencias->total() }} registros</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Periodo</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Motivo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($licencias as $licencia)
                                    <tr>
                                        <td>{{ $licencia->fecha_inicio->format('d/m/Y') }} - {{ $licencia->fecha_fin->format('d/m/Y') }}</td>
                                        <td class="text-uppercase">{{ $licencia->tipo }}</td>
                                        <td><span class="badge text-bg-secondary text-uppercase">{{ $licencia->estado }}</span></td>
                                        <td>{{ $licencia->motivo }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">No tienes solicitudes de licencia registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($licencias->hasPages())
                    <div class="card-footer">
                        {{ $licencias->links() }}
                    </div>
                @endif
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Adelantos</span>
                    <span class="badge text-bg-secondary">{{ $adelantos->total() }} registros</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Monto</th>
                                    <th>Fecha requerida</th>
                                    <th>Estado</th>
                                    <th>Motivo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($adelantos as $adelanto)
                                    <tr>
                                        <td>{{ number_format($adelanto->monto, 2) }}</td>
                                        <td>{{ $adelanto->fecha_requerida->format('d/m/Y') }}</td>
                                        <td><span class="badge text-bg-secondary text-uppercase">{{ $adelanto->estado }}</span></td>
                                        <td>{{ $adelanto->motivo }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">No tienes solicitudes de adelanto registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($adelantos->hasPages())
                    <div class="card-footer">
                        {{ $adelantos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
