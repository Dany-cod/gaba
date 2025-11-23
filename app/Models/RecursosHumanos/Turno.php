<?php

namespace App\Models\RecursosHumanos;

use App\Models\RecursosHumanos\Asistencia;
use App\Models\RecursosHumanos\HorarioEmpleado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Turno extends Model
{
    use HasFactory;

    protected $table = 'turnos';

    protected $fillable = [
        'nombre',
        'hora_inicio',
        'hora_fin',
        'requiere_traslado',
        'dias_aplicados',
        'descripcion',
    ];

    protected $casts = [
        'hora_inicio' => 'datetime:H:i:s',
        'hora_fin' => 'datetime:H:i:s',
        'requiere_traslado' => 'boolean',
        'dias_aplicados' => 'array',
    ];

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'turno_id');
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioEmpleado::class, 'turno_id');
    }
}
