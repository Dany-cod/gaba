<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        if (!isset($institucionActiva)) {
            $institucionActiva = null;
        }

        if (!isset($institucionNombre)) {
            $institucionNombre = data_get($institucionActiva, 'nombre_comercial')
                ?? data_get($institucionActiva, 'nombre')
                ?? config('app.name', 'GABA LTDA');
        }
    @endphp
        @php use Illuminate\Support\Str; @endphp
    <title>{{ $institucionNombre }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @php
        // Función helper para sanitizar strings
        function sanitizeForJson($value) {
            if (is_string($value)) {
                return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
            return $value;
        }

        $alertQueue = [];
        if (session('status')) {
            $alertQueue[] = ['type' => 'success', 'text' => sanitizeForJson(session('status'))];
        }

        if (session('success')) {
            $alertQueue[] = ['type' => 'success', 'text' => sanitizeForJson(session('success'))];
        }

        if (session('error')) {
            $alertQueue[] = ['type' => 'error', 'text' => sanitizeForJson(session('error'))];
        }

        if (session('warning')) {
            $alertQueue[] = ['type' => 'warning', 'text' => sanitizeForJson(session('warning'))];
        }

        if (session('info')) {
            $alertQueue[] = ['type' => 'info', 'text' => sanitizeForJson(session('info'))];
        }

        if ($errors->any()) {
            // Sanitizar los mensajes de error para evitar problemas con JSON
            $sanitizedMessages = array_map(function($message) {
                return sanitizeForJson($message);
            }, $errors->all());
            $alertQueue[] = ['type' => 'error', 'messages' => $sanitizedMessages];
        }

        $jsonAlerts = json_encode($alertQueue ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @endphp
</head>
<body data-app-alerts="{{ $jsonAlerts }}">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm">
            <div class="container">
                <div class="d-flex flex-column">
                    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                    @if(!empty($institucionActiva?->logo_url))
                        <img src="{{ $institucionActiva->logo_url }}" alt="Logo {{ $institucionNombre }}" class="img-fluid" style="height: 36px;">
                    @endif
                    <span class="brand-text">{{ $institucionNombre }}</span>
                    </a>
                    @if(!empty($institucionActiva?->descripcion))
                        <small class="text-muted">{{ Str::limit($institucionActiva->descripcion, 60) }}</small>
                    @endif
                </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @php($sidebarId ??= 'app-sidebar')

            <div class="container-fluid">
                @if(!empty($menuLateral))
                    <div class="d-flex justify-content-end mb-3 d-xl-none">
                        <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $sidebarId }}" aria-controls="{{ $sidebarId }}" aria-expanded="false">
                            Menú principal
                        </button>
                    </div>
                @endif

                <div class="row g-3">
                    @if(!empty($menuLateral))
                        <div class="col-12 col-xl-3 col-xxl-2">
                            <div class="collapse d-xl-block" id="{{ $sidebarId }}">
                                <div class="card border-0 shadow-lg h-100 sidebar-card">
                                    <div class="card-header bg-white">
                                        <h2 class="h6 text-uppercase mb-0">Menú principal</h2>
                                    </div>
                                    <div class="list-group list-group-flush">
                                        @foreach($menuLateral as $seccion)
                                            <div class="list-group-item bg-light fw-semibold text-uppercase small">{{ $seccion['titulo'] }}</div>
                                            @foreach($seccion['items'] as $item)
                                                <a href="{{ $item['url'] }}" class="list-group-item list-group-item-action d-flex align-items-center {{ url()->current() === $item['url'] ? 'active' : '' }}">
                                                    <i class="{{ $item['icono'] }} me-2" aria-hidden="true"></i>
                                                    <span>{{ $item['texto'] }}</span>
                                                </a>
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="{{ !empty($menuLateral) ? 'col-12 col-xl-9 col-xxl-10' : 'col-12' }}">
                        @yield('content')
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script>
        (function () {
            const escapeHtml = (value) => {
                if (typeof value !== 'string') {
                    return '';
                }

                return value
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            };

            const hydratedAlerts = document.body.dataset.appAlerts ? JSON.parse(document.body.dataset.appAlerts) : [];
            window.appAlerts = Array.isArray(window.appAlerts) ? window.appAlerts : [];

            if (Array.isArray(hydratedAlerts) && hydratedAlerts.length) {
                window.appAlerts = window.appAlerts.concat(hydratedAlerts);
            }

            document.addEventListener('DOMContentLoaded', async function () {
                // Procesar alertas SweetAlert inmediatamente
                const alertsData = document.body.dataset.appAlerts;
                console.log('Raw alerts data:', alertsData);
                console.log('Alerts data type:', typeof alertsData);
                console.log('Alerts data length:', alertsData ? alertsData.length : 'null');

                if (alertsData && alertsData !== '[]' && alertsData.trim() !== '') {
                    try {
                        // Limpiar el JSON de posibles caracteres problemáticos
                        const cleanJson = alertsData.trim();
                        console.log('Clean JSON:', cleanJson);

                        const alerts = JSON.parse(cleanJson);
                        console.log('Parsed alerts:', alerts);
                        console.log('Alerts isArray:', Array.isArray(alerts));

                        if (Array.isArray(alerts) && alerts.length > 0 && typeof Swal !== 'undefined') {
                            console.log('Processing', alerts.length, 'alerts');

                            const titleMap = {
                                success: '¡Éxito!',
                                error: 'Error',
                                warning: 'Advertencia',
                                info: 'Información',
                            };

                            for (const alert of alerts) {
                                console.log('Processing alert:', alert);

                                const options = {
                                    icon: alert.type || 'info',
                                    title: alert.title || titleMap[alert.type] || titleMap.info,
                                    confirmButtonColor: '#2563eb',
                                    timer: alert.type === 'success' ? 3000 : undefined,
                                    showConfirmButton: alert.type !== 'success',
                                };

                                if (alert.html) {
                                    options.html = alert.html;
                                } else if (Array.isArray(alert.messages)) {
                                    console.log('Alert has messages array:', alert.messages);
                                    const items = alert.messages.map(message => `<li>${escapeHtml(String(message))}</li>`).join('');
                                    options.html = `<ul class="text-start mb-0">${items}</ul>`;
                                } else if (alert.text) {
                                    console.log('Alert has text:', alert.text);
                                    options.text = alert.text;
                                }

                                console.log('Swal options:', options);
                                await Swal.fire(options);
                            }
                        } else {
                            console.log('No alerts to process or Swal not available');
                        }
                    } catch (error) {
                        console.error('Error procesando alertas SweetAlert:', error);
                        console.error('Raw data that caused error:', alertsData);
                        // Intentar mostrar el JSON problemático
                        console.error('Problematic JSON:', alertsData);
                    }
                } else {
                    console.log('No alerts data found or empty array');
                }

                // DataTables initialization
                if (window.jQuery && $.fn.DataTable) {
                    $('table.table').each(function (index) {
                        const $table = $(this);

                        if ($table.data('noDatatable') === true) {
                            return;
                        }

                        if ($.fn.DataTable.isDataTable(this)) {
                            return;
                        }

                        // Remove placeholder 'no-data' rows with colspan (causes DataTables "Incorrect column count")
                        const theadColumns = $table.find('thead th').length || 0;
                        const $firstBodyRow = $table.find('tbody tr').first();

                        if ($firstBodyRow.length && $firstBodyRow.find('td').length === 1) {
                            const colspan = parseInt($firstBodyRow.find('td').attr('colspan') || 0, 10);
                            if (colspan && colspan >= theadColumns) {
                                $firstBodyRow.remove();
                            }
                        }

                        $table.DataTable({
                            language: {
                                url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json',
                            },
                            pageLength: 10,
                            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Todos']],
                            order: [],
                            stateSave: true,
                            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                                 '<"row"<"col-sm-12"tr>>' +
                                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>' +
                                 '<"row"<"col-sm-12"B>>',
                            buttons: [
                                {
                                    extend: 'excel',
                                    text: '<i class="bi bi-file-earmark-excel"></i> Excel',
                                    className: 'btn btn-outline-success btn-sm',
                                    exportOptions: {
                                        columns: ':not(:last-child)'
                                    }
                                },
                                {
                                    extend: 'pdf',
                                    text: '<i class="bi bi-file-earmark-pdf"></i> PDF',
                                    className: 'btn btn-outline-danger btn-sm',
                                    exportOptions: {
                                        columns: ':not(:last-child)'
                                    },
                                    customize: function(doc) {
                                        doc.styles.tableHeader.fillColor = '#2563eb';
                                        doc.styles.tableHeader.color = 'white';
                                        doc.styles.tableHeader.fontSize = 12;
                                        doc.defaultStyle.fontSize = 10;
                                        doc.styles.tableBodyEven.fillColor = '#f8fafc';
                                        doc.styles.tableBodyOdd.fillColor = 'white';
                                    }
                                },
                                {
                                    extend: 'print',
                                    text: '<i class="bi bi-printer"></i> Imprimir',
                                    className: 'btn btn-outline-primary btn-sm',
                                    exportOptions: {
                                        columns: ':not(:last-child)'
                                    }
                                }
                            ]
                        });

                        const nav = $table.closest('.table-responsive').nextAll('nav').first();
                        if (nav.length) {
                            nav.addClass('d-none');
                        }
                    });
                } else {
                    console.warn('DataTables no se pudo inicializar porque jQuery o el plugin no están disponibles.');
                }

                // Intercept forms marked with .swal-confirm
                document.querySelectorAll('form.swal-confirm').forEach(function (form) {
                    form.addEventListener('submit', function (e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Confirmar acción',
                            text: '¿Está seguro que desea realizar esta acción? Esta operación no se puede deshacer.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, continuar',
                            cancelButtonText: 'Cancelar',
                            confirmButtonColor: '#dc2626',
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
