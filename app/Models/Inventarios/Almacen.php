<?php

namespace App\Models\Inventarios;

use App\Models\RecursosHumanos\Empleado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Almacen extends Model
{
    use HasFactory;

    protected $table = 'almacenes';

    protected $fillable = [
        'nombre',
        'codigo',
        'tipo',
        'direccion',
        'ciudad',
        'departamento',
        'pais',
        'telefono',
        'responsable_id',
        'notas',
    ];

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'responsable_id');
    }

    public function inventarios(): HasMany
    {
        return $this->hasMany(Inventario::class, 'almacen_id');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'inventarios', 'almacen_id', 'producto_id')
            ->withPivot([
                'cantidad_disponible',
                'cantidad_comprometida',
                'cantidad_reservada',
                'cantidad_danada',
                'ultima_actualizacion',
            ])->withTimestamps();
    }

    public function movimientosOrigen(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'almacen_origen_id');
    }

    public function movimientosDestino(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'almacen_destino_id');
    }
}
