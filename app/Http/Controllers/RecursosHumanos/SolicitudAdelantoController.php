<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\RecursosHumanos\SolicitudAdelanto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SolicitudAdelantoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver solicitudes_adelanto')->only('index');
        $this->middleware('permission:aprobar solicitudes_adelanto')->only('actualizarEstado');
    }

    public function index(Request $request): View
    {
        $estado = $request->input('estado');

        $consulta = SolicitudAdelanto::with(['empleado.puesto', 'empleado.departamento'])
            ->latest();

        if ($estado) {
            $consulta->where('estado', $estado);
        }

        $solicitudes = $consulta->paginate(20)->withQueryString();

        $resumenEstados = SolicitudAdelanto::selectRaw('estado, count(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('recursos-humanos.solicitudes.adelantos.index', [
            'solicitudes' => $solicitudes,
            'estadoSeleccionado' => $estado,
            'resumenEstados' => $resumenEstados,
        ]);
    }

    public function create(Request $request): View
    {
        $empleado = $request->user()->empleado?->load('puesto');

        abort_if(!$empleado, 404, 'No existe un expediente de empleado asociado a tu usuario.');

        return view('recursos-humanos.solicitudes.adelantos.create', [
            'empleado' => $empleado,
            'saldoDisponible' => optional($empleado->puesto)->salario_base,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $empleado = $request->user()->empleado;

        abort_if(!$empleado, 404, 'No existe un expediente de empleado asociado a tu usuario.');

        $datos = $request->validate([
            'monto' => ['required', 'numeric', 'min:1'],
            'fecha_requerida' => ['required', 'date'],
            'motivo' => ['required', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $empleado->solicitudesAdelanto()->create($datos);

        return redirect()
            ->route('recursos-humanos.solicitudes.adelantos.create')
            ->with('status', 'Solicitud de adelanto enviada correctamente.');
    }

    public function actualizarEstado(Request $request, SolicitudAdelanto $solicitud): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:pendiente,aprobada,rechazada'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $solicitud->estado = $datos['estado'];

        if (array_key_exists('observaciones', $datos)) {
            $solicitud->observaciones = $datos['observaciones'];
        }

        $solicitud->save();

        return back()->with('status', 'Estado de la solicitud actualizado.');
    }
}
