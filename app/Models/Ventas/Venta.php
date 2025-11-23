<?php

namespace App\Models\Ventas;

use App\Models\Clientes\Cliente;
use App\Models\Inventarios\Almacen;
use App\Models\Inventarios\CategoriaProducto;
use App\Models\Inventarios\Producto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'cliente_id',
        'categoria_id',
        'producto_id',
        'almacen_id',
        'usuario_id',
        'fecha_venta',
        'cantidad',
        'costo_unitario',
        'precio_unitario',
        'total',
        'notas',
        'metadatos',
    ];

    protected $casts = [
        'fecha_venta' => 'date',
        'cantidad' => 'decimal:2',
        'costo_unitario' => 'decimal:2',
        'precio_unitario' => 'decimal:2',
        'total' => 'decimal:2',
        'metadatos' => 'array',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaProducto::class, 'categoria_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(Almacen::class, 'almacen_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
