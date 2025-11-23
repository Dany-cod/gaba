<?php

namespace App\Models\Nomina;

use App\Models\RecursosHumanos\Empleado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AjustePlanillaEmpleado extends Model
{
    use HasFactory;

    protected $table = 'ajustes_planilla_empleados';

    protected $fillable = [
        'empleado_id',
        'concepto_planilla_id',
        'monto',
        'frecuencia',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function concepto(): BelongsTo
    {
        return $this->belongsTo(ConceptoPlanilla::class, 'concepto_planilla_id');
    }
}
