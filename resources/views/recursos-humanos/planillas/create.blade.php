@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Nueva planilla</h1>
                <a href="{{ route('recursos-humanos.planillas.index') }}" class="btn btn-link">Volver</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('recursos-humanos.planillas.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Código</label>
                            <input type="text" name="codigo" value="{{ old('codigo') }}" class="form-control @error('codigo') is-invalid @enderror" required>
                            @error('codigo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Tipo</label>
                                <select name="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                    @foreach(['mensual' => 'Mensual', 'quincenal' => 'Quincenal', 'semanal' => 'Semanal', 'especial' => 'Especial'] as $valor => $etiqueta)
                                        <option value="{{ $valor }}" @selected(old('tipo', 'mensual') == $valor)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Inicio de periodo</label>
                                <input type="date" name="fecha_inicio_periodo" value="{{ old('fecha_inicio_periodo') }}" class="form-control @error('fecha_inicio_periodo') is-invalid @enderror" required>
                                @error('fecha_inicio_periodo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Fin de periodo</label>
                                <input type="date" name="fecha_fin_periodo" value="{{ old('fecha_fin_periodo') }}" class="form-control @error('fecha_fin_periodo') is-invalid @enderror" required>
                                @error('fecha_fin_periodo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Fecha estimada de pago</label>
                            <input type="date" name="fecha_pago" value="{{ old('fecha_pago') }}" class="form-control @error('fecha_pago') is-invalid @enderror">
                            @error('fecha_pago')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Crear borrador</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
