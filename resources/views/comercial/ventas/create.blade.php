@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Registrar venta</h1>
                <a href="{{ route('comercial.ventas.index') }}" class="btn btn-link">Volver al listado</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form method="POST" action="{{ route('comercial.ventas.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Fecha de venta *</label>
                            <input type="date" name="fecha_venta" value="{{ old('fecha_venta', now()->toDateString()) }}" class="form-control @error('fecha_venta') is-invalid @enderror" required>
                            @error('fecha_venta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cliente</label>
                            <select name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror">
                                <option value="">Venta de mostrador</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>{{ $cliente->nombre }}</option>
                                @endforeach
                            </select>
                            @error('cliente_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Almacén *</label>
                            <select name="almacen_id" class="form-select @error('almacen_id') is-invalid @enderror" required>
                                <option value="">Selecciona un almacén</option>
                                @foreach($almacenes as $almacen)
                                    <option value="{{ $almacen->id }}" {{ old('almacen_id') == $almacen->id ? 'selected' : '' }}>{{ $almacen->nombre }}</option>
                                @endforeach
                            </select>
                            @error('almacen_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Categoría *</label>
                            <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
                                <option value="">Selecciona una categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Producto *</label>
                            <select id="producto_id" name="producto_id" class="form-select @error('producto_id') is-invalid @enderror" required>
                                <option value="">Selecciona un producto</option>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}"
                                        data-categoria="{{ $producto->categoria_id ?? 'sin' }}"
                                        data-precio-venta="{{ $producto->precio_venta ?? '' }}"
                                        data-precio-compra="{{ $producto->precio_compra ?? 0 }}"
                                        {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                        {{ $producto->nombre }} ({{ $producto->codigo_sku }})
                                    </option>
                                @endforeach
                            </select>
                            @error('producto_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cantidad *</label>
                            <input type="number" step="0.01" min="0.01" name="cantidad" value="{{ old('cantidad', 1) }}" class="form-control @error('cantidad') is-invalid @enderror" required>
                            @error('cantidad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Precio unitario (Q) *</label>
                            <input id="precio_unitario" type="number" step="0.01" min="0.01" name="precio_unitario" value="{{ old('precio_unitario') }}" class="form-control @error('precio_unitario') is-invalid @enderror" required>
                            @error('precio_unitario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Se sugiere el precio de venta configurado o el costo de compra.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notas</label>
                            <textarea name="notas" rows="3" class="form-control @error('notas') is-invalid @enderror">{{ old('notas') }}</textarea>
                            @error('notas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">Guardar venta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoriaSelect = document.getElementById('categoria_id');
        const productoSelect = document.getElementById('producto_id');
        const precioInput = document.getElementById('precio_unitario');
        const opcionesOriginales = Array.from(productoSelect.options);

        function filtrarProductosPorCategoria() {
            const categoriaSeleccionada = categoriaSelect.value || 'sin';
            const valorPrevio = productoSelect.value;

            productoSelect.innerHTML = '';
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Selecciona un producto';
            productoSelect.appendChild(placeholder);

            opcionesOriginales.forEach(function (opcion) {
                if (!opcion.value) {
                    return;
                }

                const categoriaOpcion = opcion.dataset.categoria ?? 'sin';
                if (categoriaSeleccionada === categoriaOpcion) {
                    productoSelect.appendChild(opcion.cloneNode(true));
                }
            });

            productoSelect.value = valorPrevio;
            if (productoSelect.selectedIndex === -1) {
                productoSelect.selectedIndex = 0;
            }

            actualizarPrecioSugerido();
        }

        function actualizarPrecioSugerido() {
            const opcionSeleccionada = productoSelect.selectedOptions[0];
            if (!opcionSeleccionada) {
                return;
            }

            const precioVenta = opcionSeleccionada.dataset.precioVenta;
            const precioCompra = opcionSeleccionada.dataset.precioCompra ?? '';
            const sugerido = precioVenta && parseFloat(precioVenta) > 0
                ? parseFloat(precioVenta)
                : parseFloat(precioCompra || 0);

            if (sugerido && !precioInput.value) {
                precioInput.value = sugerido.toFixed(2);
            }
        }

        categoriaSelect.addEventListener('change', filtrarProductosPorCategoria);
        productoSelect.addEventListener('change', function () {
            precioInput.value = '';
            actualizarPrecioSugerido();
        });

        filtrarProductosPorCategoria();
        actualizarPrecioSugerido();
    });
</script>
@endsection