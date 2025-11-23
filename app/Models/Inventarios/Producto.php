<?php

namespace App\Models\Inventarios;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'codigo_sku',
        'unidad_medida',
        'stock_minimo',
        'stock_maximo',
        'precio_compra',
        'precio_venta',
        'proveedor_id',
        'vida_util_dias',
        'metadatos',
        'requiere_lote',
        'requiere_serial',
        'descripcion',
    ];

    protected $casts = [
        'stock_minimo' => 'decimal:2',
        'stock_maximo' => 'decimal:2',
        'precio_compra' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'metadatos' => 'array',
        'requiere_lote' => 'boolean',
        'requiere_serial' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaProducto::class, 'categoria_id');
    }

    public function inventarios(): HasMany
    {
        return $this->hasMany(Inventario::class, 'producto_id');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Compras\Proveedor::class, 'proveedor_id');
    }

    public function almacenes(): BelongsToMany
    {
        return $this->belongsToMany(Almacen::class, 'inventarios', 'producto_id', 'almacen_id')
            ->withPivot([
                'cantidad_disponible',
                'cantidad_comprometida',
                'cantidad_reservada',
                'cantidad_danada',
                'ultima_actualizacion',
            ])->withTimestamps();
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'producto_id');
    }

    public function alertas(): HasMany
    {
        return $this->hasMany(AlertaInventario::class, 'producto_id');
    }
}
