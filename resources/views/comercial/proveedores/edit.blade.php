@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Editar proveedor</h1>
                <a href="{{ route('comercial.proveedores.index') }}" class="btn btn-link">Volver al listado</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form method="POST" action="{{ route('comercial.proveedores.update', $proveedor) }}" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <label class="form-label">Nombre comercial *</label>
                            <input type="text" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Razón social</label>
                            <input type="text" name="razon_social" value="{{ old('razon_social', $proveedor->razon_social) }}" class="form-control @error('razon_social') is-invalid @enderror">
                            @error('razon_social')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIT</label>
                            <input type="text" name="nit" value="{{ old('nit', $proveedor->nit) }}" class="form-control @error('nit') is-invalid @enderror">
                            @error('nit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="correo_electronico" value="{{ old('correo_electronico', $proveedor->correo_electronico) }}" class="form-control @error('correo_electronico') is-invalid @enderror">
                            @error('correo_electronico')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" class="form-control @error('telefono') is-invalid @enderror">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contacto principal</label>
                            <input type="text" name="contacto" value="{{ old('contacto', $proveedor->contacto) }}" class="form-control @error('contacto') is-invalid @enderror">
                            @error('contacto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono de contacto</label>
                            <input type="text" name="telefono_contacto" value="{{ old('telefono_contacto', $proveedor->telefono_contacto) }}" class="form-control @error('telefono_contacto') is-invalid @enderror">
                            @error('telefono_contacto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" value="{{ old('direccion', $proveedor->direccion) }}" class="form-control @error('direccion') is-invalid @enderror">
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ciudad</label>
                            <input type="text" name="ciudad" value="{{ old('ciudad', $proveedor->ciudad) }}" class="form-control @error('ciudad') is-invalid @enderror">
                            @error('ciudad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Departamento</label>
                            <input type="text" name="departamento" value="{{ old('departamento', $proveedor->departamento) }}" class="form-control @error('departamento') is-invalid @enderror">
                            @error('departamento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">País</label>
                            <input type="text" name="pais" value="{{ old('pais', $proveedor->pais) }}" class="form-control @error('pais') is-invalid @enderror">
                            @error('pais')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select @error('estado') is-invalid @enderror">
                                <option value="activo" {{ old('estado', $proveedor->estado) === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado', $proveedor->estado) === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">Actualizar proveedor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
