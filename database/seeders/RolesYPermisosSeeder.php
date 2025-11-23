<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesYPermisosSeeder extends Seeder
{
    public function run(): void
    {
        $permisosPorModulo = [
            'empleados' => ['ver', 'crear', 'editar', 'eliminar', 'exportar'],
            'departamentos' => ['ver', 'crear', 'editar', 'eliminar'],
            'puestos' => ['ver', 'crear', 'editar', 'eliminar'],
            'asistencias' => ['ver', 'registrar', 'aprobar', 'reportar'],
            'planillas' => ['ver', 'procesar', 'pagar', 'anular', 'reportar'],
            'solicitudes_licencia' => ['ver', 'aprobar'],
            'solicitudes_adelanto' => ['ver', 'aprobar'],
            'inventarios' => ['ver', 'crear', 'editar', 'eliminar', 'ajustar'],
            'movimientos_inventario' => ['ver', 'registrar', 'aprobar'],
            'alertas' => ['ver', 'configurar'],
            'ordenes_compra' => ['ver', 'crear', 'editar', 'aprobar', 'recepcionar'],
            'proveedores' => ['ver', 'crear', 'editar', 'eliminar'],
            'clientes' => ['ver', 'crear', 'editar', 'eliminar'],
            'compras' => ['ver', 'crear'],
            'ventas' => ['ver', 'crear'],
            'reportes_financieros' => ['ver'],
            'reportes' => ['ver', 'exportar'],
            'usuarios' => ['ver', 'crear', 'editar', 'eliminar'],
            'roles' => ['ver', 'crear', 'editar', 'eliminar'],
            'permisos' => ['ver', 'crear', 'editar', 'eliminar'],
            'institucion' => ['ver', 'actualizar'],
        ];

        $permisos = collect($permisosPorModulo)
            ->flatMap(function (array $acciones, string $modulo) {
                return collect($acciones)->map(function (string $accion) use ($modulo) {
                    return $accion . ' ' . $modulo;
                })->toArray();
            })->unique()->values();

        $permisos->each(function (string $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        });

        $roles = [
            'administrador' => $permisos,
            'supervisor' => $permisos->filter(function (string $permiso) {
                if (str_contains($permiso, 'usuarios') || str_contains($permiso, 'configurar') || str_contains($permiso, 'eliminar')) {
                    return false;
                }

                if (str_contains($permiso, 'roles') || str_contains($permiso, 'permisos')) {
                    return false;
                }

                return true;
            })->values(),
            'usuario' => $permisos->filter(function (string $permiso) {
                if (str_contains($permiso, 'roles') || str_contains($permiso, 'permisos')) {
                    return false;
                }

                return str_contains($permiso, 'ver') || str_contains($permiso, 'registrar');
            })->values(),
        ];

        foreach ($roles as $nombre => $permisosAsignados) {
            /** @var \Spatie\Permission\Models\Role $rol */
            $rol = Role::firstOrCreate(['name' => $nombre, 'guard_name' => 'web']);
            $rol->syncPermissions($permisosAsignados);
        }
    }
}
