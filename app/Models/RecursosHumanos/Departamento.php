<?php

namespace App\Models\RecursosHumanos;

use App\Models\RecursosHumanos\Empleado;
use App\Models\RecursosHumanos\Puesto;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends Model
{
    use HasFactory;

    protected $table = 'departamentos';

    protected $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'responsable_id',
    ];

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'responsable_id');
    }

    public function puestos(): HasMany
    {
        return $this->hasMany(Puesto::class, 'departamento_id');
    }
}
