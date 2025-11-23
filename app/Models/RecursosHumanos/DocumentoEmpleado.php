<?php

namespace App\Models\RecursosHumanos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoEmpleado extends Model
{
    use HasFactory;

    protected $table = 'documentos_empleados';

    protected $fillable = [
        'empleado_id',
        'tipo_documento',
        'numero_documento',
        'titulo',
        'descripcion',
        'ruta_archivo',
        'fecha_emision',
        'fecha_vencimiento',
        'estado',
        'metadatos',
    ];

    protected $casts = [
        'metadatos' => 'array',
        'fecha_emision' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }
}
