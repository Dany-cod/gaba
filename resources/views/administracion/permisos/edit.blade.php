@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h4 mb-1">Editar permiso</h1>
                    <p class="text-muted mb-0">Actualiza el nombre del permiso y la asignacion a roles.</p>
                </div>
                <a href="{{ route('administracion.permisos.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>

            <div class="card shadow-sm border-0">
                <form action="{{ route('administracion.permisos.update', $permiso) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del permiso</label>
                            <input type="text" name="name" id="nombre" class="form-control" value="{{ old('name', $permiso->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Roles asignados</label>
                            <div class="row g-2">
                                @foreach($roles as $rol)
                                    <div class="col-12 col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $rol->name }}" id="rol-{{ $loop->index }}" @checked(in_array($rol->name, old('roles', $rolesAsignados)))>
                                            <label class="form-check-label" for="rol-{{ $loop->index }}">
                                                {{ ucfirst($rol->name) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text">Determina que roles pueden utilizar este permiso.</div>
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
