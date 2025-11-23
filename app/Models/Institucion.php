<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institucion extends Model
{
    use HasFactory;

    protected $table = 'instituciones';

    protected $fillable = [
        'nombre',
        'nombre_comercial',
        'nit',
        'telefono',
        'correo_electronico',
        'sitio_web',
        'direccion',
        'logo_path',
        'descripcion',
        'metadatos',
    ];

    protected $casts = [
        'metadatos' => 'array',
    ];

    public static function primera(): ?self
    {
        return static::query()->oldest()->first();
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (empty($this->logo_path)) {
            return null;
        }

        if (filter_var($this->logo_path, FILTER_VALIDATE_URL)) {
            return $this->logo_path;
        }

        return asset('storage/' . ltrim($this->logo_path, '/'));
    }
}
