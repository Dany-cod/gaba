@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Configuración de la institución</h1>
                    <p class="text-muted mb-0">Actualiza la información corporativa mostrada en la plataforma y en los comprobantes.</p>
                </div>
            </div>

            <div class="card elevated-card border-0">
                <div class="card-body">
                    <form action="{{ route('configuracion.institucion.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="nombre" class="form-label">Nombre legal *</label>
                                <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $institucion->nombre) }}" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="nombre_comercial" class="form-label">Nombre comercial</label>
                                <input type="text" id="nombre_comercial" name="nombre_comercial" class="form-control @error('nombre_comercial') is-invalid @enderror" value="{{ old('nombre_comercial', $institucion->nombre_comercial) }}">
                                @error('nombre_comercial')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="nit" class="form-label">NIT</label>
                                <input type="text" id="nit" name="nit" class="form-control @error('nit') is-invalid @enderror" value="{{ old('nit', $institucion->nit) }}">
                                @error('nit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $institucion->telefono) }}">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="correo_electronico" class="form-label">Correo electrónico</label>
                                <input type="email" id="correo_electronico" name="correo_electronico" class="form-control @error('correo_electronico') is-invalid @enderror" value="{{ old('correo_electronico', $institucion->correo_electronico) }}">
                                @error('correo_electronico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="sitio_web" class="form-label">Sitio web</label>
                                <input type="url" id="sitio_web" name="sitio_web" class="form-control @error('sitio_web') is-invalid @enderror" value="{{ old('sitio_web', $institucion->sitio_web) }}">
                                @error('sitio_web')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" id="direccion" name="direccion" class="form-control @error('direccion') is-invalid @enderror" value="{{ old('direccion', $institucion->direccion) }}">
                                @error('direccion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea id="descripcion" name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $institucion->descripcion) }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-lg-6">
                                <label for="logo" class="form-label">Logo</label>
                                <input type="file" id="logo" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
                                <small class="form-text text-muted">Formatos permitidos: JPG, PNG, SVG. Máx 2 MB.</small>
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if($institucion->logo_url)
                                <div class="col-12 col-lg-6">
                                    <label class="form-label">Logo actual</label>
                                    <div class="border rounded p-3 text-center bg-light">
                                        <img src="{{ $institucion->logo_url }}" alt="Logo de {{ $institucion->nombre_comercial ?? $institucion->nombre }}" class="img-fluid" style="max-height: 120px;">
                                    </div>
                                </div>
                            @endif

                            <div class="col-12">
                                <h2 class="h6 text-uppercase text-muted mt-4">Redes sociales (opcional)</h2>
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="metadatos_facebook" class="form-label">Facebook</label>
                                <input type="url" id="metadatos_facebook" name="metadatos[facebook]" class="form-control @error('metadatos.facebook') is-invalid @enderror" value="{{ old('metadatos.facebook', $institucion->metadatos['facebook'] ?? null) }}" placeholder="https://facebook.com/gaba">
                                @error('metadatos.facebook')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="metadatos_instagram" class="form-label">Instagram</label>
                                <input type="url" id="metadatos_instagram" name="metadatos[instagram]" class="form-control @error('metadatos.instagram') is-invalid @enderror" value="{{ old('metadatos.instagram', $institucion->metadatos['instagram'] ?? null) }}" placeholder="https://instagram.com/gaba">
                                @error('metadatos.instagram')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="metadatos_linkedin" class="form-label">LinkedIn</label>
                                <input type="url" id="metadatos_linkedin" name="metadatos[linkedin]" class="form-control @error('metadatos.linkedin') is-invalid @enderror" value="{{ old('metadatos.linkedin', $institucion->metadatos['linkedin'] ?? null) }}" placeholder="https://linkedin.com/company/gaba">
                                @error('metadatos.linkedin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

