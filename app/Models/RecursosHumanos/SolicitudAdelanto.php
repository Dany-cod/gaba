<?php

namespace App\Models\RecursosHumanos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudAdelanto extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_adelanto';

    protected $fillable = [
        'empleado_id',
        'monto',
        'fecha_requerida',
        'motivo',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_requerida' => 'date',
    ];

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }
}
