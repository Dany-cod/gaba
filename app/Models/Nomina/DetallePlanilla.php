<?php

namespace App\Models\Nomina;

use App\Models\RecursosHumanos\Empleado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePlanilla extends Model
{
    use HasFactory;

    protected $table = 'detalles_planilla';

    protected $fillable = [
        'planilla_id',
        'empleado_id',
        'salario_base',
        'horas_extras',
        'bonificaciones',
        'viaticos',
        'deducciones',
        'adelantos',
        'salario_neto',
        'detalle_calculos',
    ];

    protected $casts = [
        'salario_base' => 'decimal:2',
        'horas_extras' => 'decimal:2',
        'bonificaciones' => 'decimal:2',
        'viaticos' => 'decimal:2',
        'deducciones' => 'decimal:2',
        'adelantos' => 'decimal:2',
        'salario_neto' => 'decimal:2',
        'detalle_calculos' => 'array',
    ];

    public function planilla(): BelongsTo
    {
        return $this->belongsTo(Planilla::class, 'planilla_id');
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }
}
