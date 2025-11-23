<?php

namespace App\Models\Clientes;

use App\Models\Inventarios\Almacen;
use App\Models\RecursosHumanos\Empleado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntregaMaterial extends Model
{
    use HasFactory;

    protected $table = 'entregas_materiales';

    protected $fillable = [
        'cliente_id',
        'sede_cliente_id',
        'empleado_id',
        'almacen_id',
        'fecha_entrega',
        'estado',
        'observaciones',
        'metadatos',
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
        'metadatos' => 'array',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(SedeCliente::class, 'sede_cliente_id');
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(Almacen::class, 'almacen_id');
    }
}
