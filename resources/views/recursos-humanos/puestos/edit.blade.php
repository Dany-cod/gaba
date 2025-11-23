@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Editar puesto</h1>
                <a href="{{ route('recursos-humanos.puestos.index') }}" class="btn btn-link">Volver</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('recursos-humanos.puestos.update', $puesto) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Departamento</label>
                            <select name="departamento_id" class="form-select @error('departamento_id') is-invalid @enderror" required>
                                <option value="">Seleccione un departamento</option>
                                @foreach($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}" @selected(old('departamento_id', $puesto->departamento_id) == $departamento->id)>
                                        {{ $departamento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('departamento_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" value="{{ old('nombre', $puesto->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Código</label>
                            <input type="text" name="codigo" value="{{ old('codigo', $puesto->codigo) }}" class="form-control @error('codigo') is-invalid @enderror" required>
                            @error('codigo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tipo de salario</label>
                                <select name="tipo_salario" class="form-select @error('tipo_salario') is-invalid @enderror" required>
                                    @foreach(['mensual' => 'Mensual', 'por_hora' => 'Por hora', 'por_contrato' => 'Por contrato'] as $valor => $etiqueta)
                                        <option value="{{ $valor }}" @selected(old('tipo_salario', $puesto->tipo_salario) == $valor)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                @error('tipo_salario')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Salario base (opcional)</label>
                                <input type="number" step="0.01" name="salario_base" value="{{ old('salario_base', $puesto->salario_base) }}" class="form-control @error('salario_base') is-invalid @enderror">
                                @error('salario_base')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label class="form-label">Horas semanales (opcional)</label>
                                <input type="number" name="horas_semanales" value="{{ old('horas_semanales', $puesto->horas_semanales) }}" class="form-control @error('horas_semanales') is-invalid @enderror" min="0" max="168">
                                @error('horas_semanales')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $puesto->descripcion) }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
