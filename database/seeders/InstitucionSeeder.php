<?php

namespace Database\Seeders;

use App\Models\Institucion;
use Illuminate\Database\Seeder;

class InstitucionSeeder extends Seeder
{
    public function run(): void
    {
        Institucion::updateOrCreate(
            ['id' => 1],
            [
                'nombre' => 'GABA LTDA',
                'nombre_comercial' => 'GABA LTDA',
                'nit' => 'CF',
                'telefono' => '+591 000 00 000',
                'correo_electronico' => 'contacto@gaba.com',
                'sitio_web' => 'https://www.gaba.com',
                'direccion' => 'La Paz Bolivia',
                'descripcion' => 'GABA LTDA - Gestión administrativa y comercial.',
            ]
        );
    }
}
