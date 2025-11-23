@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Solicitud de licencia</h1>
                    <p class="text-muted mb-0">Registra una solicitud de permiso o licencia para notificar a recursos humanos.</p>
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
                    <form method="POST" action="{{ route('recursos-humanos.solicitudes.licencias.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="fecha_inicio">Fecha de inicio</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fecha_fin">Fecha de fin</label>
                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tipo">Tipo de licencia</label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                @foreach(['medica' => 'Medica', 'personal' => 'Personal', 'vacaciones' => 'Vacaciones', 'maternidad' => 'Maternidad', 'paternidad' => 'Paternidad', 'otro' => 'Otro'] as $clave => $texto)
                                    <option value="{{ $clave }}" @selected(old('tipo') === $clave)>{{ $texto }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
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

