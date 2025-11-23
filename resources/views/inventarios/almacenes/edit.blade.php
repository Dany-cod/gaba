@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Editar almacén</h1>
                <a href="{{ route('inventarios.almacenes.index') }}" class="btn btn-link">Volver al listado</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form method="POST" action="{{ route('inventarios.almacenes.update', $almacen) }}" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" value="{{ old('nombre', $almacen->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Código interno *</label>
                            <input type="text" name="codigo" value="{{ old('codigo', $almacen->codigo) }}" class="form-control @error('codigo') is-invalid @enderror" required>
                            @error('codigo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipo de almacén *</label>
                            <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                <option value="">Selecciona un tipo</option>
                                @foreach(['principal' => 'Principal', 'secundario' => 'Secundario', 'transito' => 'En tránsito', 'devoluciones' => 'Devoluciones'] as $valor => $texto)
                                    <option value="{{ $valor }}" {{ old('tipo', $almacen->tipo) === $valor ? 'selected' : '' }}>{{ $texto }}</option>
                                @endforeach
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Responsable</label>
                            <select name="responsable_id" class="form-select @error('responsable_id') is-invalid @enderror">
                                <option value="">Sin asignar</option>
                                @foreach($responsables as $empleado)
                                    <option value="{{ $empleado->id }}" {{ old('responsable_id', $almacen->responsable_id) == $empleado->id ? 'selected' : '' }}>
                                        {{ $empleado->nombre_completo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('responsable_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" value="{{ old('telefono', $almacen->telefono) }}" class="form-control @error('telefono') is-invalid @enderror">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">País</label>
                            <input type="text" name="pais" value="{{ old('pais', $almacen->pais) }}" class="form-control @error('pais') is-invalid @enderror">
                            @error('pais')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Departamento</label>
                            <input type="text" name="departamento" value="{{ old('departamento', $almacen->departamento) }}" class="form-control @error('departamento') is-invalid @enderror">
                            @error('departamento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ciudad</label>
                            <input type="text" name="ciudad" value="{{ old('ciudad', $almacen->ciudad) }}" class="form-control @error('ciudad') is-invalid @enderror">
                            @error('ciudad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Dirección</label>
                            <textarea name="direccion" rows="2" class="form-control @error('direccion') is-invalid @enderror">{{ old('direccion', $almacen->direccion) }}</textarea>
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notas</label>
                            <textarea name="notas" rows="3" class="form-control @error('notas') is-invalid @enderror">{{ old('notas', $almacen->notas) }}</textarea>
                            @error('notas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
