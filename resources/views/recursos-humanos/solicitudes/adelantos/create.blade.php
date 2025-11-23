@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Solicitud de adelanto de sueldo</h1>
                    <p class="text-muted mb-0">Completa los datos para solicitar un adelanto sobre tu proximo pago.</p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-link">Volver</a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <p class="mb-1"><strong>Se encontraron errores:</strong></p>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('recursos-humanos.solicitudes.adelantos.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="monto">Monto solicitado</label>
                            <div class="input-group">
                                <span class="input-group-text">Bs</span>
                                <input type="number" class="form-control" id="monto" name="monto" step="0.01" min="1" value="{{ old('monto') }}" required>
                            </div>
                            <small class="text-muted">Salario base actual: {{ number_format($saldoDisponible ?? 0, 2) }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fecha_requerida">Fecha requerida</label>
                            <input type="date" class="form-control" id="fecha_requerida" name="fecha_requerida" value="{{ old('fecha_requerida') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="motivo">Motivo</label>
                            <input type="text" class="form-control" id="motivo" name="motivo" maxlength="255" value="{{ old('motivo') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="observaciones">Detalles adicionales</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" rows="4">{{ old('observaciones') }}</textarea>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Enviar solicitud</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

