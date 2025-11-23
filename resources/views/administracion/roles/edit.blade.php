@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h4 mb-1">Editar rol</h1>
                    <p class="text-muted mb-0">Actualiza la información del rol y sus permisos asignados.</p>
                </div>
                <a href="{{ route('administracion.roles.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>

            <div class="card shadow-sm border-0">
                <form action="{{ route('administracion.roles.update', $rol) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del rol</label>
                            <input type="text" name="name" id="nombre" class="form-control" value="{{ old('name', $rol->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Permisos asignados</label>
                            <div class="row g-2">
                                @foreach($permisos as $permiso)
                                    <div class="col-12 col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permiso->name }}" id="permiso-{{ $loop->index }}" @checked(in_array($permiso->name, old('permissions', $permisosAsignados)))>
                                            <label class="form-check-label" for="permiso-{{ $loop->index }}">
                                                {{ ucfirst($permiso->name) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text">Marca los permisos que permaneceran vinculados al rol.</div>
                        </div>
                    </div>
                    <div class="card-footer bg-white text-end">
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
