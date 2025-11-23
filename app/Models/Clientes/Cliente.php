<?php

namespace App\Models\Clientes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'razon_social',
        'nit',
        'correo_electronico',
        'telefono',
        'nombre_contacto',
        'telefono_contacto',
        'estado',
        'notas',
        'metadatos',
    ];

    protected $casts = [
        'metadatos' => 'array',
    ];

    public function sedes(): HasMany
    {
        return $this->hasMany(SedeCliente::class, 'cliente_id');
    }

    public function entregasMateriales(): HasMany
    {
        return $this->hasMany(EntregaMaterial::class, 'cliente_id');
    }
}
