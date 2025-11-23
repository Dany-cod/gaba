<?php

namespace App\Models\RecursosHumanos;

use App\Models\Nomina\DetallePlanilla;
use App\Models\RecursosHumanos\Asistencia;
use App\Models\RecursosHumanos\DocumentoEmpleado;
use App\Models\RecursosHumanos\HorarioEmpleado;
use App\Models\RecursosHumanos\SolicitudAdelanto;
use App\Models\RecursosHumanos\SolicitudLicencia;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'codigo_empleado',
        'nombres',
        'apellidos',
        'nombre_preferido',
        'correo_electronico',
        'telefono_principal',
        'telefono_secundario',
        'direccion',
        'ciudad',
        'departamento',
        'codigo_postal',
        'pais',
        'tipo_identificacion',
        'numero_identificacion',
        'fecha_nacimiento',
        'fecha_ingreso',
        'fecha_fin_contrato',
        'estado_laboral',
        'tipo_contrato',
        'tipo_turno',
        'departamento_id',
        'puesto_id',
        'supervisor_id',
        'usuario_id',
        'tipo_salario',
        'monto_salario',
        'tarifa_hora',
        'contacto_emergencia_nombre',
        'contacto_emergencia_telefono',
        'contacto_emergencia_relacion',
        'informacion_adicional',
        'notas',
    ];

    protected $casts = [
        'informacion_adicional' => 'array',
        'fecha_nacimiento' => 'date',
        'fecha_ingreso' => 'date',
        'fecha_fin_contrato' => 'date',
        'monto_salario' => 'decimal:2',
        'tarifa_hora' => 'decimal:2',
    ];

    public function getNombreCompletoAttribute(): string
    {
        $nombre = trim(($this->nombres ?? '') . ' ' . ($this->apellidos ?? ''));

        if ($nombre !== '') {
            return $nombre;
        }

        if (! empty($this->nombre_preferido)) {
            return $this->nombre_preferido;
        }

        if (! empty($this->numero_identificacion)) {
            return $this->numero_identificacion;
        }

        return 'Empleado #' . ($this->id ?? '');
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function puesto(): BelongsTo
    {
        return $this->belongsTo(Puesto::class, 'puesto_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(self::class, 'supervisor_id');
    }

    public function colaboradores(): HasMany
    {
        return $this->hasMany(self::class, 'supervisor_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(DocumentoEmpleado::class, 'empleado_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'empleado_id');
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioEmpleado::class, 'empleado_id');
    }

    public function detallesPlanilla(): HasMany
    {
        return $this->hasMany(DetallePlanilla::class, 'empleado_id');
    }

    public function solicitudesLicencia(): HasMany
    {
        return $this->hasMany(SolicitudLicencia::class, 'empleado_id');
    }

    public function solicitudesAdelanto(): HasMany
    {
        return $this->hasMany(SolicitudAdelanto::class, 'empleado_id');
    }
}
