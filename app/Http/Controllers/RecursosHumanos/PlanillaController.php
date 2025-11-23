<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\Nomina\Planilla;
use App\Models\RecursosHumanos\Empleado;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlanillaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver planillas')->only(['index', 'show']);
        $this->middleware('permission:procesar planillas')->only(['create', 'store']);
        $this->middleware('permission:pagar planillas')->only(['pagar']);
        $this->middleware('permission:anular planillas')->only(['anular']);
    }

    public function index(): View
    {
        $planillas = Planilla::orderByDesc('fecha_fin_periodo')->paginate(20);

        return view('recursos-humanos.planillas.index', compact('planillas'));
    }

    public function show(Planilla $planilla): View
    {
        $planilla->load(['detalles.empleado']);

        $empleadosDisponibles = Empleado::with('puesto')
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->whereNotIn('id', $planilla->detalles->pluck('empleado_id'))
            ->get();

        $planillaEditable = !in_array($planilla->estado, ['pagada', 'anulada'], true);

        return view('recursos-humanos.planillas.show', compact('planilla', 'empleadosDisponibles', 'planillaEditable'));
    }

    public function create(): View
    {
        return view('recursos-humanos.planillas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:50', 'unique:planillas,codigo'],
            'tipo' => ['required', 'in:mensual,quincenal,semanal,especial'],
            'fecha_inicio_periodo' => ['required', 'date'],
            'fecha_fin_periodo' => ['required', 'date', 'after_or_equal:fecha_inicio_periodo'],
            'fecha_pago' => ['nullable', 'date'],
        ]);

        $planilla = Planilla::create($datos);

        return redirect()
            ->route('recursos-humanos.planillas.show', $planilla)
            ->with('status', 'Planilla creada en borrador.');
    }

    public function pagar(Planilla $planilla): RedirectResponse
    {
        $planilla->update(['estado' => 'pagada']);

        return redirect()
            ->route('recursos-humanos.planillas.show', $planilla)
            ->with('status', 'Planilla marcada como pagada.');
    }

    public function anular(Planilla $planilla): RedirectResponse
    {
        $planilla->update(['estado' => 'anulada']);

        return redirect()
            ->route('recursos-humanos.planillas.show', $planilla)
            ->with('status', 'Planilla anulada.');
    }

    public function misDetalles(Request $request): View
    {
        $empleado = $request->user()->empleado;

        abort_if(!$empleado, 404, 'No existe un expediente de empleado asociado a tu usuario.');

        $anio = $request->integer('anio');
        $estado = $request->input('estado');

        $detallesBase = $empleado->detallesPlanilla()
            ->with('planilla');

        if ($anio) {
            $detallesBase->whereHas('planilla', function ($query) use ($anio) {
                $query->whereYear('fecha_fin_periodo', $anio);
            });
        }

        if ($estado) {
            $detallesBase->whereHas('planilla', function ($query) use ($estado) {
                $query->where('estado', $estado);
            });
        }

        $detalles = (clone $detallesBase)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $totales = [
            'salario_base' => (clone $detallesBase)->sum('salario_base'),
            'horas_extras' => (clone $detallesBase)->sum('horas_extras'),
            'bonificaciones' => (clone $detallesBase)->sum('bonificaciones'),
            'viaticos' => (clone $detallesBase)->sum('viaticos'),
            'deducciones' => (clone $detallesBase)->sum('deducciones'),
            'adelantos' => (clone $detallesBase)->sum('adelantos'),
            'salario_neto' => (clone $detallesBase)->sum('salario_neto'),
        ];

        $aniosDisponibles = Planilla::whereHas('detalles', function ($query) use ($empleado) {
            $query->where('empleado_id', $empleado->id);
        })
            ->selectRaw('YEAR(fecha_fin_periodo) as anio')
            ->distinct()
            ->orderByDesc('anio')
            ->pluck('anio');

        return view('recursos-humanos.planillas.mis-detalles', [
            'empleado' => $empleado,
            'detalles' => $detalles,
            'totales' => $totales,
            'anioSeleccionado' => $anio,
            'estadoSeleccionado' => $estado,
            'aniosDisponibles' => $aniosDisponibles,
        ]);
    }
}
