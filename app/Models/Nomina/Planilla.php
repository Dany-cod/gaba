<?php

namespace App\Models\Nomina;

use App\Models\Nomina\DetallePlanilla;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Planilla extends Model
{
    use HasFactory;

    protected $table = 'planillas';

    protected $fillable = [
        'codigo',
        'tipo',
        'fecha_inicio_periodo',
        'fecha_fin_periodo',
        'fecha_pago',
        'estado',
        'total_bruto',
        'total_deducciones',
        'total_neto',
        'metadatos',
    ];

    protected $casts = [
        'fecha_inicio_periodo' => 'date',
        'fecha_fin_periodo' => 'date',
        'fecha_pago' => 'date',
        'metadatos' => 'array',
        'total_bruto' => 'decimal:2',
        'total_deducciones' => 'decimal:2',
        'total_neto' => 'decimal:2',
    ];

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePlanilla::class, 'planilla_id');
    }

    public function empleados(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\Models\RecursosHumanos\Empleado::class,
            'detalles_planilla',
            'planilla_id',
            'empleado_id'
        )->withPivot([
            'salario_base',
            'horas_extras',
            'bonificaciones',
            'viaticos',
            'deducciones',
            'adelantos',
            'salario_neto',
            'detalle_calculos',
        ])->withTimestamps();
    }

    public function recalcularTotales(): void
    {
        $this->load('detalles');

        $totalBruto = $this->detalles->reduce(function ($carry, DetallePlanilla $detalle) {
            return $carry + (float) $detalle->salario_base + (float) $detalle->horas_extras + (float) $detalle->bonificaciones + (float) $detalle->viaticos;
        }, 0.0);

        $totalDeducciones = $this->detalles->sum(function (DetallePlanilla $detalle) {
            return (float) $detalle->deducciones + (float) $detalle->adelantos;
        });

        $totalNeto = $this->detalles->sum(function (DetallePlanilla $detalle) {
            return (float) $detalle->salario_neto;
        });

        $this->forceFill([
            'total_bruto' => $totalBruto,
            'total_deducciones' => $totalDeducciones,
            'total_neto' => $totalNeto,
        ])->save();
    }
}
