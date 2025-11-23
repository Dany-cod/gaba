<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Recibo de venta #{{ str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 24px; }
        h1, h2, h3 { margin: 0; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .logo { max-height: 64px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .info-table td { padding: 4px 0; vertical-align: top; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .details-table th, .details-table td { border: 1px solid #d1d5db; padding: 8px 6px; text-align: left; }
        .details-table th { background-color: #f3f4f6; }
        .text-right { text-align: right; }
        .footer { margin-top: 36px; font-size: 11px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>{{ $institucion?->nombre_comercial ?? $institucion?->nombre ?? 'GABA LTDA' }}</h1>
            <p style="margin: 4px 0 0;">
                {{ $institucion?->direccion ?? 'La Paz - Bolivia' }}<br>
                Tel: {{ $institucion?->telefono ?? 'N/D' }} &bull; {{ $institucion?->correo_electronico ?? 'info@gaba.com' }}
            </p>
        </div>
        @if(!empty($institucion?->logo_url))
            <div>
                <img src="{{ $institucion->logo_url }}" class="logo" alt="Logo {{ $institucion?->nombre ?? 'GABA' }}">
            </div>
        @endif
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Recibo de venta:</strong> #{{ str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT) }}</td>
            <td><strong>Fecha:</strong> {{ $venta->fecha_venta->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Cliente:</strong> {{ optional($venta->cliente)->nombre ?? 'Mostrador' }}</td>
            <td><strong>NIT cliente:</strong> {{ optional($venta->cliente)->nit ?? 'CF' }}</td>
        </tr>
        <tr>
            <td><strong>Registrado por:</strong> {{ optional($venta->usuario)->name ?? 'N/D' }}</td>
            <td><strong>Almacén origen:</strong> {{ $venta->almacen->nombre }}</td>
        </tr>
    </table>

    <table class="details-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Categoría</th>
                <th class="text-right">Cantidad</th>
                <th class="text-right">Precio unitario</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $venta->producto->nombre }}</td>
                <td>{{ optional($venta->categoria)->nombre ?? 'Sin categoría' }}</td>
                <td class="text-right">{{ number_format($venta->cantidad, 2) }}</td>
                <td class="text-right">Q {{ number_format($venta->precio_unitario, 2) }}</td>
                <td class="text-right">Q {{ number_format($venta->total, 2) }}</td>
            </tr>
        </tbody>
    </table>

    @if(!empty($venta->notas))
        <p style="margin-top: 16px;"><strong>Notas:</strong> {{ $venta->notas }}</p>
    @endif

    <div class="footer">
        <p>Documento generado automáticamente por el sistema GABA LTDA. {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
