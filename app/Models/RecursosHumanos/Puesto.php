<?php

namespace App\Models\RecursosHumanos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Puesto extends Model
{
    use HasFactory;

    protected $table = 'puestos';

    protected $fillable = [
        'departamento_id',
        'nombre',
        'codigo',
        'tipo_salario',
        'salario_base',
        'horas_semanales',
        'descripcion',
    ];

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'puesto_id');
    }
}
