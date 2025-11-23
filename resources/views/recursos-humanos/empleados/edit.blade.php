@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Editar empleado</h1>
                <a href="{{ route('recursos-humanos.empleados.index') }}" class="btn btn-link">Volver al listado</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('recursos-humanos.empleados.update', $empleado) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Código de empleado</label>
                                <input type="text" value="{{ $empleado->codigo_empleado }}" class="form-control" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nombres</label>
                                <input type="text" name="nombres" value="{{ old('nombres', $empleado->nombres) }}" class="form-control @error('nombres') is-invalid @enderror" required>
                                @error('nombres')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Apellidos</label>
                                <input type="text" name="apellidos" value="{{ old('apellidos', $empleado->apellidos) }}" class="form-control @error('apellidos') is-invalid @enderror" required>
                                @error('apellidos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CI</label>
                                <input type="text" name="numero_identificacion" value="{{ old('numero_identificacion', $empleado->numero_identificacion) }}" class="form-control @error('numero_identificacion') is-invalid @enderror" required>
                                @error('numero_identificacion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Se usará como contraseña inicial o de restablecimiento.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="correo_electronico" value="{{ old('correo_electronico', $empleado->correo_electronico) }}" class="form-control @error('correo_electronico') is-invalid @enderror" required>
                                @error('correo_electronico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Será el usuario para iniciar sesión.</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Teléfono principal</label>
                                <input type="text" name="telefono_principal" value="{{ old('telefono_principal', $empleado->telefono_principal) }}" class="form-control @error('telefono_principal') is-invalid @enderror">
                                @error('telefono_principal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fecha de ingreso</label>
                                <input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso', optional($empleado->fecha_ingreso)->toDateString()) }}" class="form-control @error('fecha_ingreso') is-invalid @enderror">
                                @error('fecha_ingreso')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Departamento</label>
                                <select name="departamento_id" class="form-select @error('departamento_id') is-invalid @enderror">
                                    <option value="">Seleccione una opción</option>
                                    @foreach($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" @selected(old('departamento_id', $empleado->departamento_id) == $departamento->id)>
                                            {{ $departamento->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('departamento_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Puesto</label>
                                <select name="puesto_id" class="form-select @error('puesto_id') is-invalid @enderror">
                                    <option value="">Seleccione una opción</option>
                                    @foreach($puestos as $puesto)
                                        <option value="{{ $puesto->id }}" @selected(old('puesto_id', $empleado->puesto_id) == $puesto->id)>
                                            {{ $puesto->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('puesto_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Supervisor inmediato</label>
                                <select name="supervisor_id" class="form-select @error('supervisor_id') is-invalid @enderror">
                                    <option value="">Sin supervisor</option>
                                    @foreach($supervisores as $supervisor)
                                        <option value="{{ $supervisor->id }}" @selected(old('supervisor_id', $empleado->supervisor_id) == $supervisor->id)>
                                            {{ $supervisor->apellidos }}, {{ $supervisor->nombres }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supervisor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Estado laboral</label>
                                <select name="estado_laboral" class="form-select @error('estado_laboral') is-invalid @enderror" required>
                                    @foreach(['activo' => 'Activo', 'inactivo' => 'Inactivo', 'licencia' => 'En licencia', 'retirado' => 'Retirado'] as $valor => $etiqueta)
                                        <option value="{{ $valor }}" @selected(old('estado_laboral', $empleado->estado_laboral) == $valor)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                @error('estado_laboral')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Rol de usuario</label>
                                <select name="rol" class="form-select @error('rol') is-invalid @enderror" required>
                                    <option value="">Seleccione un rol</option>
                                    @php($rolActual = optional($empleado->usuario?->roles->first())->name)
                                    @foreach($roles as $rol)
                                        <option value="{{ $rol->name }}" @selected(old('rol', $rolActual) === $rol->name)>
                                            {{ ucfirst($rol->name) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('rol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
