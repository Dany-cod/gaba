<?php

namespace App\Models\Inventarios;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlertaInventario extends Model
{
    use HasFactory;

    protected $table = 'alertas_inventario';

    protected $fillable = [
        'producto_id',
        'almacen_id',
        'tipo_alerta',
        'valor_referencia',
        'fecha_objetivo',
        'activa',
        'fecha_notificacion',
        'metadatos',
    ];

    protected $casts = [
        'valor_referencia' => 'decimal:2',
        'activa' => 'boolean',
        'fecha_objetivo' => 'date',
        'fecha_notificacion' => 'datetime',
        'metadatos' => 'array',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(Almacen::class, 'almacen_id');
    }
}
