@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Registrar asistencia</h1>
                <a href="{{ route('recursos-humanos.asistencias.index') }}" class="btn btn-link">Volver</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('recursos-humanos.asistencias.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Empleado</label>
                            <select name="empleado_id" class="form-select @error('empleado_id') is-invalid @enderror" required>
                                <option value="">Seleccione un colaborador</option>
                                @foreach($empleados as $empleado)
                                    <option value="{{ $empleado->id }}" @selected(old('empleado_id') == $empleado->id)>
                                        {{ $empleado->apellidos }}, {{ $empleado->nombres }}
                                    </option>
                                @endforeach
                            </select>
                            @error('empleado_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Turno (opcional)</label>
                            <select name="turno_id" class="form-select @error('turno_id') is-invalid @enderror">
                                <option value="">Sin turno asignado</option>
                                @foreach($turnos as $turno)
                                    <option value="{{ $turno->id }}" @selected(old('turno_id') == $turno->id)>{{ $turno->nombre }}</option>
                                @endforeach
                            </select>
                            @error('turno_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Fecha</label>
                                <input type="date" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" class="form-control @error('fecha') is-invalid @enderror" required>
                                @error('fecha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Hora de entrada</label>
                                <input type="time" name="hora_entrada" value="{{ old('hora_entrada') }}" class="form-control @error('hora_entrada') is-invalid @enderror">
                                @error('hora_entrada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Hora de salida</label>
                                <input type="time" name="hora_salida" value="{{ old('hora_salida') }}" class="form-control @error('hora_salida') is-invalid @enderror">
                                @error('hora_salida')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label">Estatus</label>
                                <select name="estatus" class="form-select @error('estatus') is-invalid @enderror" required>
                                    @foreach(['puntual' => 'Puntual', 'retraso' => 'Retraso', 'falta' => 'Falta', 'vacaciones' => 'Vacaciones', 'licencia' => 'Licencia'] as $valor => $etiqueta)
                                        <option value="{{ $valor }}" @selected(old('estatus') == $valor)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                @error('estatus')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tipo de registro</label>
                                <select name="tipo_registro" class="form-select @error('tipo_registro') is-invalid @enderror" required>
                                    <option value="manual" @selected(old('tipo_registro', 'manual') == 'manual')>Manual</option>
                                    <option value="automatico" @selected(old('tipo_registro') == 'automatico')>Automático</option>
                                </select>
                                @error('tipo_registro')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones" rows="3" class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones') }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Guardar asistencia</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
