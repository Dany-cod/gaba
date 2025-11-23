<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\RecursosHumanos\Asistencia;
use App\Models\RecursosHumanos\Empleado;
use App\Models\RecursosHumanos\Turno;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsistenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver asistencias')->only(['index']);
        $this->middleware('permission:registrar asistencias')->only(['create', 'store']);
        $this->middleware('permission:aprobar asistencias')->only(['aprobar']);
    }

    public function misRegistros(Request $request): View
    {
        $empleado = $request->user()->empleado;

        abort_if(!$empleado, 404, 'No existe un expediente de empleado asociado a tu usuario.');

        $desde = $request->input('desde');
        $hasta = $request->input('hasta');

        if (!$desde || !$hasta) {
            $inicioMes = Carbon::now()->startOfMonth()->toDateString();
            $finMes = Carbon::now()->endOfMonth()->toDateString();
            $desde = $desde ?: $inicioMes;
            $hasta = $hasta ?: $finMes;
        }

        if ($desde > $hasta) {
            [$desde, $hasta] = [$hasta, $desde];
        }

        $estatus = $request->input('estatus');

        $baseQuery = $empleado->asistencias()
            ->with('turno')
            ->whereBetween('fecha', [$desde, $hasta]);

        if ($estatus) {
            $baseQuery->where('estatus', $estatus);
        }

        $resumenPorEstatus = (clone $baseQuery)
            ->select('estatus', DB::raw('count(*) as total'))
            ->groupBy('estatus')
            ->pluck('total', 'estatus');

        $asistencias = (clone $baseQuery)
            ->orderByDesc('fecha')
            ->orderByDesc('hora_entrada')
            ->paginate(25)
            ->withQueryString();

        return view('recursos-humanos.asistencias.mis-registros', [
            'empleado' => $empleado,
            'asistencias' => $asistencias,
            'desde' => $desde,
            'hasta' => $hasta,
            'estatusSeleccionado' => $estatus,
            'resumenPorEstatus' => $resumenPorEstatus,
        ]);
    }

    public function index(Request $request): View
    {
        $filtroFecha = $request->input('fecha', Carbon::now()->toDateString());

        $asistencias = Asistencia::with(['empleado', 'turno'])
            ->whereDate('fecha', $filtroFecha)
            ->orderBy('hora_entrada')
            ->paginate(25);

        return view('recursos-humanos.asistencias.index', compact('asistencias', 'filtroFecha'));
    }

    public function create(): View
    {
        $empleados = Empleado::orderBy('apellidos')->get();
        $turnos = Turno::orderBy('nombre')->get();

        return view('recursos-humanos.asistencias.create', compact('empleados', 'turnos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'empleado_id' => ['required', 'exists:empleados,id'],
            'turno_id' => ['nullable', 'exists:turnos,id'],
            'fecha' => ['required', 'date'],
            'hora_entrada' => ['nullable', 'date_format:H:i'],
            'hora_salida' => ['nullable', 'date_format:H:i', 'after_or_equal:hora_entrada'],
            'estatus' => ['required', 'in:puntual,retraso,falta,vacaciones,licencia'],
            'tipo_registro' => ['required', 'in:manual,automatico'],
            'observaciones' => ['nullable', 'string'],
        ]);

        Asistencia::updateOrCreate(
            ['empleado_id' => $datos['empleado_id'], 'fecha' => $datos['fecha']],
            $datos
        );

        return redirect()
            ->route('recursos-humanos.asistencias.index', ['fecha' => $datos['fecha']])
            ->with('status', 'Asistencia registrada correctamente.');
    }

    public function aprobar(Asistencia $asistencia): RedirectResponse
    {
        $asistencia->update(['aprobada' => true]);

        return redirect()
            ->back()
            ->with('status', 'Asistencia aprobada.');
    }
}
