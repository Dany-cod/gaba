<?php

namespace App\Models\Clientes;

use App\Models\RecursosHumanos\Empleado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SedeCliente extends Model
{
    use HasFactory;

    protected $table = 'sedes_clientes';

    protected $fillable = [
        'cliente_id',
        'nombre',
        'codigo',
        'direccion',
        'ciudad',
        'departamento',
        'pais',
        'telefono',
        'supervisor_id',
        'metadatos',
    ];

    protected $casts = [
        'metadatos' => 'array',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'supervisor_id');
    }

    public function entregas(): HasMany
    {
        return $this->hasMany(EntregaMaterial::class, 'sede_cliente_id');
    }
}
