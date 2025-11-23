@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h4 mb-1">Crear permiso</h1>
                    <p class="text-muted mb-0">Registra un nuevo permiso para asociarlo a los roles del sistema.</p>
                </div>
                <a href="{{ route('administracion.permisos.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>

            <div class="card shadow-sm border-0">
                <form action="{{ route('administracion.permisos.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del permiso</label>
                            <input type="text" name="name" id="nombre" class="form-control" value="{{ old('name') }}" required>
                            <div class="form-text">Ejemplo: "ver usuarios", "editar inventarios".</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Asignar a roles</label>
                            <div class="row g-2">
                                @foreach($roles as $rol)
                                    <div class="col-12 col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $rol->name }}" id="rol-{{ $loop->index }}" @checked(in_array($rol->name, old('roles', [])))>
                                            <label class="form-check-label" for="rol-{{ $loop->index }}">
                                                {{ ucfirst($rol->name) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text">Opcional: asigna este permiso a roles existentes inmediatamente.</div>
                        </div>
                    </div>
                    <div class="card-footer bg-white text-end">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
