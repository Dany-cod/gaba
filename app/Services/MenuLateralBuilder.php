<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use function collect;

class MenuLateralBuilder
{
    /**
     * Build the lateral menu for the given user.
     */
    public function build(User $usuario): array
    {
        $secciones = [
            [
                'titulo' => 'Panel',
                'items' => [
                    [
                        'texto' => 'Inicio',
                        'ruta' => 'home',
                        'permiso' => null,
                        'icono' => 'bi bi-house-door',
                    ],
                ],
            ],
            [
                'titulo' => 'Recursos humanos',
                'items' => [
                    [
                        'texto' => 'Empleados',
                        'ruta' => 'recursos-humanos.empleados.index',
                        'permiso' => 'ver empleados',
                        'icono' => 'bi bi-person-badge',
                    ],
                    [
                        'texto' => 'Asistencias',
                        'ruta' => 'recursos-humanos.asistencias.index',
                        'permiso' => 'ver asistencias',
                        'icono' => 'bi bi-clock',
                    ],
                    [
                        'texto' => 'Planillas',
                        'ruta' => 'recursos-humanos.planillas.index',
                        'permiso' => 'ver planillas',
                        'icono' => 'bi bi-cash-stack',
                    ],
                    [
                        'texto' => 'Licencias',
                        'ruta' => 'recursos-humanos.solicitudes.licencias.index',
                        'permiso' => 'ver solicitudes_licencia',
                        'icono' => 'bi bi-file-earmark-text',
                    ],
                    [
                        'texto' => 'Adelantos',
                        'ruta' => 'recursos-humanos.solicitudes.adelantos.index',
                        'permiso' => 'ver solicitudes_adelanto',
                        'icono' => 'bi bi-credit-card',
                    ],
                    [
                        'texto' => 'Departamentos',
                        'ruta' => 'recursos-humanos.departamentos.index',
                        'permiso' => 'ver departamentos',
                        'icono' => 'bi bi-building',
                    ],
                    [
                        'texto' => 'Puestos',
                        'ruta' => 'recursos-humanos.puestos.index',
                        'permiso' => 'ver puestos',
                        'icono' => 'bi bi-folder',
                    ],
                ],
            ],
            [
                'titulo' => 'Inventarios',
                'items' => [
                    [
                        'texto' => 'Productos',
                        'ruta' => 'inventarios.productos.index',
                        'permiso' => 'ver inventarios',
                        'icono' => 'bi bi-box-seam',
                    ],
                    [
                        'texto' => 'Existencias',
                        'ruta' => 'inventarios.existencias.index',
                        'permiso' => 'ver inventarios',
                        'icono' => 'bi bi-bar-chart',
                    ],
                    [
                        'texto' => 'Categorías',
                        'ruta' => 'inventarios.categorias.index',
                        'permiso' => 'ver inventarios',
                        'icono' => 'bi bi-tags',
                    ],
                    [
                        'texto' => 'Almacenes',
                        'ruta' => 'inventarios.almacenes.index',
                        'permiso' => 'ver inventarios',
                        'icono' => 'bi bi-house',
                    ],
                ],
            ],
            [
                'titulo' => 'Comercial',
                'items' => [
                    [
                        'texto' => 'Proveedores',
                        'ruta' => 'comercial.proveedores.index',
                        'permiso' => 'ver proveedores',
                        'icono' => 'bi bi-building',
                    ],
                    [
                        'texto' => 'Clientes',
                        'ruta' => 'comercial.clientes.index',
                        'permiso' => 'ver clientes',
                        'icono' => 'bi bi-people',
                    ],
                    [
                        'texto' => 'Compras',
                        'ruta' => 'comercial.compras.index',
                        'permiso' => 'ver compras',
                        'icono' => 'bi bi-cart',
                    ],
                    [
                        'texto' => 'Ventas',
                        'ruta' => 'comercial.ventas.index',
                        'permiso' => 'ver ventas',
                        'icono' => 'bi bi-cash',
                    ],
                ],
            ],
            [
                'titulo' => 'Reportes',
                'items' => [
                    [
                        'texto' => 'Dashboard',
                        'ruta' => 'reportes.dashboard',
                        'permiso' => 'ver reportes',
                        'icono' => 'bi bi-bar-chart',
                    ],
                    [
                        'texto' => 'Ganancias',
                        'ruta' => 'comercial.reportes.ganancias',
                        'permiso' => 'ver reportes_financieros',
                        'icono' => 'bi bi-graph-up',
                    ],
                ],
            ],
            [
                'titulo' => 'Administración',
                'items' => [
                    [
                        'texto' => 'Usuarios',
                        'ruta' => 'administracion.usuarios.index',
                        'permiso' => 'ver usuarios',
                        'icono' => 'bi bi-person',
                    ],
                    [
                        'texto' => 'Roles',
                        'ruta' => 'administracion.roles.index',
                        'permiso' => 'ver roles',
                        'icono' => 'bi bi-shield-lock',
                    ],
                    [
                        'texto' => 'Permisos',
                        'ruta' => 'administracion.permisos.index',
                        'permiso' => 'ver permisos',
                        'icono' => 'bi bi-shield-check',
                    ],
                ],
            ],
            [
                'titulo' => 'Configuración',
                'items' => [
                    [
                        'texto' => 'Institución',
                        'ruta' => 'configuracion.institucion.edit',
                        'permiso' => 'ver institucion',
                        'icono' => 'bi bi-gear',
                    ],
                ],
            ],
        ];

        // Sección de perfil disponible para todos los usuarios autenticados
        $secciones[] = [
            'titulo' => 'Mi cuenta',
            'items' => [
                [
                    'texto' => 'Mi perfil',
                    'ruta' => 'perfil.show',
                    'permiso' => null,
                    'icono' => 'bi bi-person-circle',
                ],
            ],
        ];

        if ($usuario->empleado) {
            $secciones[] = [
                'titulo' => 'Mis registros',
                'items' => [
                    [
                        'texto' => 'Mis asistencias',
                        'ruta' => 'recursos-humanos.asistencias.mis-registros',
                        'permiso' => null,
                        'icono' => 'bi bi-calendar-check',
                    ],
                    [
                        'texto' => 'Mis sueldos',
                        'ruta' => 'recursos-humanos.planillas.mis-detalles',
                        'permiso' => null,
                        'icono' => 'bi bi-cash-stack',
                    ],
                    [
                        'texto' => 'Mis solicitudes',
                        'ruta' => 'recursos-humanos.solicitudes.mias',
                        'permiso' => null,
                        'icono' => 'bi bi-file-earmark-text',
                    ],
                    [
                        'texto' => 'Solicitar licencia',
                        'ruta' => 'recursos-humanos.solicitudes.licencias.create',
                        'permiso' => null,
                        'icono' => 'bi bi-file-earmark-plus',
                    ],
                    [
                        'texto' => 'Solicitar adelanto',
                        'ruta' => 'recursos-humanos.solicitudes.adelantos.create',
                        'permiso' => null,
                        'icono' => 'bi bi-credit-card',
                    ],
                ],
            ];
        }

        return collect($secciones)
            ->map(function (array $seccion) use ($usuario) {
                $itemsDisponibles = collect($seccion['items'])
                    ->map(function (array $item) {
                        if (!empty($item['ruta']) && Route::has($item['ruta'])) {
                            $item['url'] = route($item['ruta']);
                        }

                        return $item;
                    })
                    ->filter(function (array $item) use ($usuario) {
                        if (!empty($item['permiso']) && !$usuario->can($item['permiso'])) {
                            return false;
                        }

                        return !empty($item['url'] ?? null);
                    })
                    ->values()
                    ->all();

                if (empty($itemsDisponibles)) {
                    return null;
                }

                return [
                    'titulo' => $seccion['titulo'],
                    'items' => $itemsDisponibles,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
