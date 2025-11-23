@extends('layouts.app')

@section('content')
<style>
    .chart-panel {
        position: relative;
        height: 260px;
    }

    @media (max-width: 767.98px) {
        .chart-panel {
            height: 220px;
        }
    }
</style>

<div class="container">
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Ventas mes actual</p>
                    <h2 class="h4 mb-0">Q {{ number_format($totalVentasMes, 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Compras mes actual</p>
                    <h2 class="h4 mb-0">Q {{ number_format($totalComprasMes, 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Clientes registrados</p>
                    <h2 class="h4 mb-0">{{ number_format($clientesRegistrados) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <p class="text-muted text-uppercase small mb-1">Proveedores registrados</p>
                    <h2 class="h4 mb-0">{{ number_format($proveedoresRegistrados) }}</h2>
                    <p class="text-muted small mb-0">Ticket promedio: Q {{ number_format($ticketPromedio, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Panel de reportes</h1>
            <p class="text-muted mb-0">Visualiza indicadores clave, tendencias de ventas y compras, así como la salud del inventario.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-4">
                        <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Resumen mensual</h2>
                    <div class="chart-panel">
                        <canvas id="chartComprasVentas"></canvas>
                    </div>
                    <p class="text-muted small mt-3 mb-0">Se muestran los últimos 6 meses de compras y ventas registradas.</p>
                </div>
                        </div>
        </div>
        <div class="col-12 col-lg-4">
                    <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Top productos vendidos</h2>
                    <div class="chart-panel">
                        <canvas id="chartTopProductos"></canvas>
                    </div>
                    <p class="text-muted small mt-3 mb-0">Basado en la cantidad total vendida (top 5).</p>
                </div>
                    </div>
        </div>
        <div class="col-12 col-lg-4">
                    <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Estado del inventario</h2>
                    <div class="chart-panel">
                        <canvas id="chartEstadoStock"></canvas>
                    </div>
                    <p class="text-muted small mt-3 mb-0">Clasificación según los niveles mínimos y máximos configurados por producto.</p>
                </div>
                    </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-6">
                        <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Nuevos clientes vs proveedores</h2>
                    <div class="chart-panel">
                        <canvas id="chartAltasClientesProveedores"></canvas>
                    </div>
                    <p class="text-muted small mt-3 mb-0">Registros creados por mes durante los últimos 6 meses.</p>
                </div>
                </div>
        </div>
        <div class="col-12 col-lg-6">
                    <div class="card elevated-card border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Ticket promedio de ventas</h2>
                    <div class="chart-panel">
                        <canvas id="chartTicketPromedio"></canvas>
                    </div>
                    <p class="text-muted small mt-3 mb-0">Comparativo entre ticket promedio y total de ingresos por mes.</p>
                </div>
                </div>
        </div>
    </div>

    <div class="card elevated-card border-0">
        <div class="card-body">
            <h2 class="h6 text-uppercase text-muted mb-3">Ventas por categoría</h2>
            @if($ventasPorCategoria->isEmpty())
                    <p class="text-muted mb-0">Todavía no existen ventas agrupadas por categoría.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th class="text-end">Total vendido (Q)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ventasPorCategoria as $registro)
                                <tr>
                                    <td>{{ $registro['categoria'] }}</td>
                                    <td class="text-end">Q {{ number_format($registro['total'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="card elevated-card border-0 mt-4">
        <div class="card-body">
            <h2 class="h6 text-uppercase text-muted mb-3">Compras por categoría</h2>
            @if($comprasPorCategoria->isEmpty())
                    <p class="text-muted mb-0">Todavía no existen compras agrupadas por categoría.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th class="text-end">Total comprado (Q)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($comprasPorCategoria as $registro)
                                <tr>
                                    <td>{{ $registro['categoria'] }}</td>
                                    <td class="text-end">Q {{ number_format($registro['total'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const etiquetas = @json($labels);
            const comprasDataset = @json($comprasSeries);
            const ventasDataset = @json($ventasSeries);
            const topProductos = @json($topProductos);
            const estadoStock = @json($conteoStock);
            const clientesDataset = @json($clientesSeries);
            const proveedoresDataset = @json($proveedoresSeries);
            const ticketPromedio = @json($ticketPromedio);

            const ctxComprasVentas = document.getElementById('chartComprasVentas');
            if (ctxComprasVentas) {
                new Chart(ctxComprasVentas, {
                    type: 'line',
                    data: {
                        labels: etiquetas,
                        datasets: [
                            {
                                label: 'Compras',
                                data: comprasDataset,
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                                tension: 0.35,
                                fill: true,
                                pointRadius: 4,
                            },
                            {
                                label: 'Ventas',
                                data: ventasDataset,
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                                tension: 0.35,
                                fill: true,
                                pointRadius: 4,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: (value) => 'Q ' + value.toLocaleString('es-GT', { minimumFractionDigits: 0 }),
                                }
                            }
                        }
                    }
                });
            }

            const ctxTopProductos = document.getElementById('chartTopProductos');
            if (ctxTopProductos && topProductos.length) {
                new Chart(ctxTopProductos, {
                    type: 'doughnut',
                    data: {
                        labels: topProductos.map(item => item.nombre),
                        datasets: [
                            {
                                data: topProductos.map(item => item.total),
                                backgroundColor: ['#6366f1', '#f97316', '#22d3ee', '#a855f7', '#ef4444'],
                                borderWidth: 1,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            }
                        }
                    }
                });
            }

            const ctxEstadoStock = document.getElementById('chartEstadoStock');
            if (ctxEstadoStock) {
                new Chart(ctxEstadoStock, {
                    type: 'bar',
                    data: {
                        labels: ['Stock bajo', 'Óptimo', 'Sobre stock'],
                        datasets: [
                            {
                                label: 'Cantidad de productos',
                                data: [estadoStock.bajo, estadoStock.optimo, estadoStock.alto],
                                backgroundColor: ['#f97316', '#22c55e', '#3b82f6'],
                                borderRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                }
                            }
                        }
                    }
                });
            }

            const ctxAltas = document.getElementById('chartAltasClientesProveedores');
            if (ctxAltas) {
                new Chart(ctxAltas, {
                    type: 'bar',
                    data: {
                        labels: etiquetas,
                        datasets: [
                            {
                                label: 'Clientes',
                                data: clientesDataset,
                                backgroundColor: 'rgba(99, 102, 241, 0.7)',
                                borderRadius: 6,
                            },
                            {
                                label: 'Proveedores',
                                data: proveedoresDataset,
                                backgroundColor: 'rgba(249, 115, 22, 0.7)',
                                borderRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }

            const ctxTicket = document.getElementById('chartTicketPromedio');
            if (ctxTicket) {
                const totalVentas = ventasDataset;
                const ticket = totalVentas.map(() => ticketPromedio);

                new Chart(ctxTicket, {
                    type: 'line',
                    data: {
                        labels: etiquetas,
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Ingresos (Q)',
                                data: totalVentas,
                                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                                borderColor: '#3b82f6',
                                borderWidth: 1,
                                borderRadius: 6,
                                order: 2,
                            },
                            {
                                type: 'line',
                                label: 'Ticket promedio (Q)',
                                data: ticket,
                                borderColor: '#64748b',
                                backgroundColor: '#64748b',
                                borderDash: [6, 6],
                                fill: false,
                                tension: 0.2,
                                order: 1,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: (value) => 'Q ' + value.toLocaleString('es-GT', { minimumFractionDigits: 0 }),
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
