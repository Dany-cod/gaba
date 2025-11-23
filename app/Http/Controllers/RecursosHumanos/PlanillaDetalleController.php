<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\Nomina\DetallePlanilla;
use App\Models\Nomina\Planilla;
use App\Models\RecursosHumanos\Empleado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PlanillaDetalleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:procesar planillas']);
    }

    public function store(Request $request, Planilla $planilla): RedirectResponse
    {
        $this->asegurarPlanillaEditable($planilla);

        $datos = $request->validate([
            'empleado_id' => [
                'required',
                'exists:empleados,id',
                Rule::unique('detalles_planilla', 'empleado_id')->where('planilla_id', $planilla->id),
            ],
            'salario_base' => ['nullable', 'numeric', 'min:0'],
            'horas_extras' => ['nullable', 'numeric', 'min:0'],
            'bonificaciones' => ['nullable', 'numeric', 'min:0'],
            'viaticos' => ['nullable', 'numeric', 'min:0'],
            'deducciones' => ['nullable', 'numeric', 'min:0'],
            'adelantos' => ['nullable', 'numeric', 'min:0'],
            'comentarios' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($planilla, $datos) {
            $empleado = Empleado::with('puesto')->findOrFail($datos['empleado_id']);

            $salarioBase = (float) ($datos['salario_base'] ?? 0);
            if ($salarioBase <= 0) {
                $salarioBase = (float) optional($empleado->puesto)->salario_base;
            }

            $salarioBase = max(0, $salarioBase);

            $extras = (float) ($datos['horas_extras'] ?? 0);
            $bonificaciones = (float) ($datos['bonificaciones'] ?? 0);
            $viaticos = (float) ($datos['viaticos'] ?? 0);
            $deducciones = (float) ($datos['deducciones'] ?? 0);
            $adelantos = (float) ($datos['adelantos'] ?? 0);

            $salarioNeto = max(0, ($salarioBase + $extras + $bonificaciones + $viaticos) - ($deducciones + $adelantos));

            $planilla->detalles()->create([
                'empleado_id' => $datos['empleado_id'],
                'salario_base' => $salarioBase,
                'horas_extras' => $extras,
                'bonificaciones' => $bonificaciones,
                'viaticos' => $viaticos,
                'deducciones' => $deducciones,
                'adelantos' => $adelantos,
                'salario_neto' => $salarioNeto,
                'detalle_calculos' => $datos['comentarios'] ? ['comentarios' => $datos['comentarios']] : null,
            ]);

            $planilla->recalcularTotales();
        });

        return back()->with('status', 'Colaborador agregado a la planilla.');
    }

    public function update(Request $request, Planilla $planilla, DetallePlanilla $detalle): RedirectResponse
    {
        $this->asegurarPlanillaEditable($planilla);
        $this->asegurarDetallePertenece($planilla, $detalle);

        $datos = $request->validate([
            'salario_base' => ['required', 'numeric', 'min:0'],
            'horas_extras' => ['nullable', 'numeric', 'min:0'],
            'bonificaciones' => ['nullable', 'numeric', 'min:0'],
            'viaticos' => ['nullable', 'numeric', 'min:0'],
            'deducciones' => ['nullable', 'numeric', 'min:0'],
            'adelantos' => ['nullable', 'numeric', 'min:0'],
            'comentarios' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($planilla, $detalle, $datos) {
            $salarioBase = (float) $datos['salario_base'];
            $extras = (float) ($datos['horas_extras'] ?? 0);
            $bonificaciones = (float) ($datos['bonificaciones'] ?? 0);
            $viaticos = (float) ($datos['viaticos'] ?? 0);
            $deducciones = (float) ($datos['deducciones'] ?? 0);
            $adelantos = (float) ($datos['adelantos'] ?? 0);

            $salarioNeto = max(0, ($salarioBase + $extras + $bonificaciones + $viaticos) - ($deducciones + $adelantos));

            $detalle->update([
                'salario_base' => $salarioBase,
                'horas_extras' => $extras,
                'bonificaciones' => $bonificaciones,
                'viaticos' => $viaticos,
                'deducciones' => $deducciones,
                'adelantos' => $adelantos,
                'salario_neto' => $salarioNeto,
                'detalle_calculos' => $datos['comentarios'] ? ['comentarios' => $datos['comentarios']] : null,
            ]);

            $planilla->recalcularTotales();
        });

        return back()->with('status', 'Detalle actualizado correctamente.');
    }

    public function destroy(Planilla $planilla, DetallePlanilla $detalle): RedirectResponse
    {
        $this->asegurarPlanillaEditable($planilla);
        $this->asegurarDetallePertenece($planilla, $detalle);

        DB::transaction(function () use ($planilla, $detalle) {
            $detalle->delete();
            $planilla->recalcularTotales();
        });

        return back()->with('status', 'El colaborador fue retirado de la planilla.');
    }

    private function asegurarPlanillaEditable(Planilla $planilla): void
    {
        if (in_array($planilla->estado, ['pagada', 'anulada'], true)) {
            throw ValidationException::withMessages([
                'planilla' => 'La planilla ya no admite modificaciones en su estado actual.',
            ]);
        }
    }

    private function asegurarDetallePertenece(Planilla $planilla, DetallePlanilla $detalle): void
    {
        if ($detalle->planilla_id !== $planilla->id) {
            abort(404);
        }
    }
}
