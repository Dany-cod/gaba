<?php

namespace App\Models\Compras;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'razon_social',
        'nit',
        'correo_electronico',
        'telefono',
        'direccion',
        'ciudad',
        'departamento',
        'pais',
        'contacto',
        'telefono_contacto',
        'estado',
        'metadatos',
    ];

    protected $casts = [
        'metadatos' => 'array',
    ];

    public function ordenesCompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'proveedor_id');
    }
}
