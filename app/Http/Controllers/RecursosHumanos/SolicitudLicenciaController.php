<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use App\Models\RecursosHumanos\SolicitudLicencia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SolicitudLicenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver solicitudes_licencia')->only('index');
        $this->middleware('permission:aprobar solicitudes_licencia')->only('actualizarEstado');
    }

    public function index(Request $request): View
    {
        $estado = $request->input('estado');
        $tipo = $request->input('tipo');

        $consulta = SolicitudLicencia::with(['empleado.puesto', 'empleado.departamento'])
            ->latest();

        if ($estado) {
            $consulta->where('estado', $estado);
        }

        if ($tipo) {
            $consulta->where('tipo', $tipo);
        }

        $solicitudes = $consulta->paginate(20)->withQueryString();

        $resumenEstados = SolicitudLicencia::selectRaw('estado, count(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('recursos-humanos.solicitudes.licencias.index', [
            'solicitudes' => $solicitudes,
            'estadoSeleccionado' => $estado,
            'tipoSeleccionado' => $tipo,
            'resumenEstados' => $resumenEstados,
        ]);
    }

    public function create(Request $request): View
    {
        $empleado = $request->user()->empleado;

        abort_if(!$empleado, 404, 'No existe un expediente de empleado asociado a tu usuario.');

        return view('recursos-humanos.solicitudes.licencias.create', [
            'empleado' => $empleado,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $empleado = $request->user()->empleado;

        abort_if(!$empleado, 404, 'No existe un expediente de empleado asociado a tu usuario.');

        $datos = $request->validate([
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'motivo' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'in:medica,personal,vacaciones,maternidad,paternidad,otro'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $empleado->solicitudesLicencia()->create($datos);

        return redirect()
            ->route('recursos-humanos.solicitudes.licencias.create')
            ->with('status', 'Solicitud de licencia enviada correctamente.');
    }

    public function actualizarEstado(Request $request, SolicitudLicencia $solicitud): RedirectResponse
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
