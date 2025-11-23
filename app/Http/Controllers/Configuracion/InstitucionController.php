<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\Institucion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstitucionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver institucion')->only('edit');
        $this->middleware('permission:actualizar institucion')->only('update');
    }

    public function edit(): View
    {
        $institucion = Institucion::primera() ?? new Institucion([
            'nombre' => 'GABA LTDA',
            'nombre_comercial' => 'GABA LTDA',
        ]);

        return view('configuracion.institucion.edit', compact('institucion'));
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'nombre_comercial' => ['nullable', 'string', 'max:150'],
            'nit' => ['nullable', 'string', 'max:45'],
            'telefono' => ['nullable', 'string', 'max:45'],
            'correo_electronico' => ['nullable', 'email', 'max:150'],
            'sitio_web' => ['nullable', 'url', 'max:200'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'metadatos' => ['nullable', 'array'],
            'metadatos.facebook' => ['nullable', 'url', 'max:200'],
            'metadatos.instagram' => ['nullable', 'url', 'max:200'],
            'metadatos.linkedin' => ['nullable', 'url', 'max:200'],
        ]);

        $institucion = Institucion::primera() ?? new Institucion();

        if ($request->hasFile('logo')) {
            if ($institucion->logo_path && Storage::disk('public')->exists($institucion->logo_path)) {
                Storage::disk('public')->delete($institucion->logo_path);
            }

            $rutaLogo = $request->file('logo')->store('institucion', 'public');
            $datos['logo_path'] = $rutaLogo;
        }

        unset($datos['logo']);

        $institucion->fill($datos);
        $institucion->save();

        return redirect()
            ->route('configuracion.institucion.edit')
            ->with('status', 'Datos de la institución actualizados correctamente.');
    }
}
