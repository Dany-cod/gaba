<?php

namespace App\Models\Nomina;

use App\Models\Nomina\AjustePlanillaEmpleado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConceptoPlanilla extends Model
{
    use HasFactory;

    protected $table = 'conceptos_planilla';

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'es_fijo',
        'es_editable',
        'aplica_bonificacion',
        'aplica_descuento',
        'valor_por_defecto',
        'metadatos',
    ];

    protected $casts = [
        'es_fijo' => 'boolean',
        'es_editable' => 'boolean',
        'aplica_bonificacion' => 'boolean',
        'aplica_descuento' => 'boolean',
        'valor_por_defecto' => 'decimal:2',
        'metadatos' => 'array',
    ];

    public function ajustes(): HasMany
    {
        return $this->hasMany(AjustePlanillaEmpleado::class, 'concepto_planilla_id');
    }
}
