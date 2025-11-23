<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosInicialesSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'admin',
                'email' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'administrador',
            ],
        ];

        foreach ($usuarios as $datosUsuario) {
            $role = $datosUsuario['role'];
            unset($datosUsuario['role']);

            $usuario = User::updateOrCreate(
                ['email' => $datosUsuario['email']],
                $datosUsuario
            );

            $usuario->syncRoles([$role]);
        }
    }
}
