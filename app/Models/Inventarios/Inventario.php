<?php

namespace App\Models\Inventarios;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventario extends Model
{
    use HasFactory;

    protected $table = 'inventarios';

    protected $fillable = [
        'almacen_id',
        'producto_id',
        'cantidad_disponible',
        'cantidad_comprometida',
        'cantidad_reservada',
        'cantidad_danada',
        'ultima_actualizacion',
    ];

    protected $casts = [
        'cantidad_disponible' => 'decimal:2',
        'cantidad_comprometida' => 'decimal:2',
        'cantidad_reservada' => 'decimal:2',
        'cantidad_danada' => 'decimal:2',
        'ultima_actualizacion' => 'datetime',
    ];

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(Almacen::class, 'almacen_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'inventario_id');
    }
}
