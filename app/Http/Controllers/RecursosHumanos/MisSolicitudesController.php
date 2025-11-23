<?php

namespace App\Http\Controllers\RecursosHumanos;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MisSolicitudesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $usuario = $request->user();
        $empleado = $usuario->empleado;

        abort_if(!$empleado, 404, 'No existe un expediente de empleado asociado a tu usuario.');

        $licencias = $empleado->solicitudesLicencia()
            ->latest()
            ->paginate(10, ['*'], 'licencias_pagina')
            ->withQueryString();

        $adelantos = $empleado->solicitudesAdelanto()
            ->latest()
            ->paginate(10, ['*'], 'adelantos_pagina')
            ->withQueryString();

        return view('recursos-humanos.solicitudes.mis-solicitudes', [
            'empleado' => $empleado,
            'licencias' => $licencias,
            'adelantos' => $adelantos,
        ]);
    }
}
