@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Editar producto</h1>
                <a href="{{ route('inventarios.productos.index') }}" class="btn btn-link">Volver</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('inventarios.productos.update', $producto) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="form-control @error('nombre') is-invalid @enderror" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Código SKU</label>
                                <input type="text" name="codigo_sku" value="{{ old('codigo_sku', $producto->codigo_sku) }}" class="form-control @error('codigo_sku') is-invalid @enderror" required>
                                @error('codigo_sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Categoría</label>
                                <select name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
                                    <option value="">Sin categoría</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Proveedor principal</label>
                                <select name="proveedor_id" class="form-select @error('proveedor_id') is-invalid @enderror">
                                    <option value="">Selecciona un proveedor</option>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->id }}" @selected(old('proveedor_id', $producto->proveedor_id) == $proveedor->id)>
                                            {{ $proveedor->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('proveedor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Unidad de medida</label>
                                <input type="text" name="unidad_medida" value="{{ old('unidad_medida', $producto->unidad_medida) }}" class="form-control @error('unidad_medida') is-invalid @enderror" required>
                                @error('unidad_medida')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <label class="form-label">Stock mínimo</label>
                                <input type="number" step="0.01" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo) }}" class="form-control @error('stock_minimo') is-invalid @enderror" required>
                                @error('stock_minimo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stock máximo</label>
                                <input type="number" step="0.01" name="stock_maximo" value="{{ old('stock_maximo', $producto->stock_maximo) }}" class="form-control @error('stock_maximo') is-invalid @enderror" required>
                                @error('stock_maximo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Precio de compra</label>
                                <input type="number" step="0.01" name="precio_compra" value="{{ old('precio_compra', $producto->precio_compra) }}" class="form-control @error('precio_compra') is-invalid @enderror" required>
                                @error('precio_compra')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <label class="form-label">Precio de venta (opcional)</label>
                                <input type="number" step="0.01" name="precio_venta" value="{{ old('precio_venta', $producto->precio_venta) }}" class="form-control @error('precio_venta') is-invalid @enderror">
                                @error('precio_venta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="requiere_lote" value="1" id="requiere_lote" @checked(old('requiere_lote', $producto->requiere_lote))>
                                    <label class="form-check-label" for="requiere_lote">Requiere control por lote</label>
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="requiere_serial" value="1" id="requiere_serial" @checked(old('requiere_serial', $producto->requiere_serial))>
                                    <label class="form-check-label" for="requiere_serial">Requiere número de serie</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $producto->descripcion) }}</textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
