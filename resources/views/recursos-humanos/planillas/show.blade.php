@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-0">Planilla {{ $planilla->codigo }}</h1>
            <p class="text-muted mb-0">Periodo: {{ $planilla->fecha_inicio_periodo->format('d/m/Y') }} - {{ $planilla->fecha_fin_periodo->format('d/m/Y') }}</p>
        </div>
        <div class="text-end">
            <a href="{{ route('recursos-humanos.planillas.index') }}" class="btn btn-link">Volver</a>
            @can('pagar planillas')
                @if($planilla->estado !== 'pagada')
                    <form action="{{ route('recursos-humanos.planillas.pagar', $planilla) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">Marcar como pagada</button>
                    </form>
                @endif
            @endcan
            @can('anular planillas')
                @if($planilla->estado !== 'anulada')
                    <form action="{{ route('recursos-humanos.planillas.anular', $planilla) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Anular</button>
                    </form>
                @endif
            @endcan
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <p class="mb-1"><strong>Hay errores en el formulario:</strong></p>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <p class="text-muted mb-1">Estado</p>
                    <span class="badge text-bg-secondary text-uppercase">{{ $planilla->estado }}</span>
                </div>
                <div class="col-md-3">
                    <p class="text-muted mb-1">Fecha de pago</p>
                    <strong>{{ optional($planilla->fecha_pago)->format('d/m/Y') ?? 'Sin definir' }}</strong>
                </div>
                <div class="col-md-3">
                    <p class="text-muted mb-1">Total bruto</p>
                    <strong>{{ number_format($planilla->total_bruto, 2) }}</strong>
                </div>
                <div class="col-md-3">
                    <p class="text-muted mb-1">Total deducciones</p>
                    <strong>{{ number_format($planilla->total_deducciones, 2) }}</strong>
                </div>
                <div class="col-md-3">
                    <p class="text-muted mb-1">Total neto</p>
                    <strong>{{ number_format($planilla->total_neto, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>

    @if($planillaEditable)
        <div class="card mb-4">
            <div class="card-header">Agregar colaborador a la planilla</div>
            <div class="card-body">
                @if($empleadosDisponibles->isEmpty())
                    <p class="text-muted mb-0">Todos los empleados activos ya fueron incluidos en esta planilla.</p>
                @else
                    <form action="{{ route('recursos-humanos.planillas.detalles.store', $planilla) }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label for="empleado_id" class="form-label">Empleado</label>
                            <select name="empleado_id" id="empleado_id" class="form-select" required>
                                <option value="">Seleccione</option>
                                @foreach($empleadosDisponibles as $empleado)
                                    @php($salarioPuesto = optional($empleado->puesto)->salario_base ?? 0)
                                    <option value="{{ $empleado->id }}" data-salario="{{ number_format((float) $salarioPuesto, 2, '.', '') }}" @selected((int) old('empleado_id') === $empleado->id)>
                                        {{ $empleado->apellidos }}, {{ $empleado->nombres }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="salario_base" class="form-label">Salario base</label>
                            @php($salarioInicial = optional(optional($empleadosDisponibles->first())->puesto)->salario_base ?? 0)
                            <input type="number" step="0.01" min="0" id="salario_base" name="salario_base" class="form-control" value="{{ old('salario_base', number_format((float) $salarioInicial, 2, '.', '')) }}">
                        </div>
                        <div class="col-md-4">
                            <label for="horas_extras" class="form-label">Horas extras</label>
                            <input type="number" step="0.01" min="0" id="horas_extras" name="horas_extras" class="form-control" value="{{ old('horas_extras', '0.00') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="bonificaciones" class="form-label">Bonificaciones</label>
                            <input type="number" step="0.01" min="0" id="bonificaciones" name="bonificaciones" class="form-control" value="{{ old('bonificaciones', '0.00') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="viaticos" class="form-label">Viaticos</label>
                            <input type="number" step="0.01" min="0" id="viaticos" name="viaticos" class="form-control" value="{{ old('viaticos', '0.00') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="adelantos" class="form-label">Adelantos</label>
                            <input type="number" step="0.01" min="0" id="adelantos" name="adelantos" class="form-control" value="{{ old('adelantos', '0.00') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="deducciones" class="form-label">Descuentos adicionales</label>
                            <input type="number" step="0.01" min="0" id="deducciones" name="deducciones" class="form-control" value="{{ old('deducciones', '0.00') }}">
                        </div>
                        <div class="col-md-8">
                            <label for="comentarios" class="form-label">Comentarios</label>
                            <textarea id="comentarios" name="comentarios" class="form-control" rows="2">{{ old('comentarios') }}</textarea>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Agregar a la planilla</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">Detalle de colaboradores</div>
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Empleado</th>
                        <th>Salario base</th>
                        <th>Horas extras</th>
                        <th>Bonificaciones</th>
                        <th>Viaticos</th>
                        <th>Adelantos</th>
                        <th>Deducciones</th>
                        <th>Salario neto</th>
                        <th>Comentarios</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($planilla->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->empleado->apellidos }}, {{ $detalle->empleado->nombres }}</td>
                            <td>{{ number_format($detalle->salario_base, 2) }}</td>
                            <td>{{ number_format($detalle->horas_extras, 2) }}</td>
                            <td>{{ number_format($detalle->bonificaciones, 2) }}</td>
                            <td>{{ number_format($detalle->viaticos, 2) }}</td>
                            <td>{{ number_format($detalle->adelantos, 2) }}</td>
                            <td>{{ number_format($detalle->deducciones, 2) }}</td>
                            <td><strong>{{ number_format($detalle->salario_neto, 2) }}</strong></td>
                            <td>{{ $detalle->detalle_calculos['comentarios'] ?? 'Sin comentarios' }}</td>
                            <td class="text-end">
                                @if($planillaEditable)
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#detalle-form-{{ $detalle->id }}" aria-expanded="false" aria-controls="detalle-form-{{ $detalle->id }}">
                                        Editar
                                    </button>
                                    <form action="{{ route('recursos-humanos.planillas.detalles.destroy', [$planilla, $detalle]) }}" method="POST" class="d-inline swal-confirm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @if($planillaEditable)
                            <tr class="collapse" id="detalle-form-{{ $detalle->id }}">
                                <td colspan="10" class="bg-light">
                                    <form action="{{ route('recursos-humanos.planillas.detalles.update', [$planilla, $detalle]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Salario base</label>
                                                <input type="number" step="0.01" min="0" name="salario_base" class="form-control" value="{{ $detalle->salario_base }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Horas extras</label>
                                                <input type="number" step="0.01" min="0" name="horas_extras" class="form-control" value="{{ $detalle->horas_extras }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Bonificaciones</label>
                                                <input type="number" step="0.01" min="0" name="bonificaciones" class="form-control" value="{{ $detalle->bonificaciones }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Viaticos</label>
                                                <input type="number" step="0.01" min="0" name="viaticos" class="form-control" value="{{ $detalle->viaticos }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Adelantos</label>
                                                <input type="number" step="0.01" min="0" name="adelantos" class="form-control" value="{{ $detalle->adelantos }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Deducciones</label>
                                                <input type="number" step="0.01" min="0" name="deducciones" class="form-control" value="{{ $detalle->deducciones }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Comentarios</label>
                                                <textarea name="comentarios" rows="2" class="form-control">{{ $detalle->detalle_calculos['comentarios'] ?? '' }}</textarea>
                                            </div>
                                            <div class="col-12 d-flex justify-content-end">
                                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">Aún no se agregan colaboradores a esta planilla.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        (function () {
            var selectEmpleado = document.getElementById('empleado_id');
            var inputSalario = document.getElementById('salario_base');

            if (!selectEmpleado || !inputSalario) {
                return;
            }

            var asignarSalario = function () {
                var opcion = selectEmpleado.options[selectEmpleado.selectedIndex];
                if (!opcion) {
                    return;
                }
                var salario = opcion.getAttribute('data-salario');
                if (salario) {
                    inputSalario.value = salario;
                }
            };

            selectEmpleado.addEventListener('change', asignarSalario);

            if (!inputSalario.value || Number(inputSalario.value) === 0) {
                asignarSalario();
            }
        })();
    </script>
</div>
@endsection

