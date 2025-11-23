<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_empleado', 12)->unique();
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('nombre_preferido')->nullable();
            $table->string('correo_electronico')->nullable()->unique();
            $table->string('telefono_principal')->nullable();
            $table->string('telefono_secundario')->nullable();
            $table->string('direccion')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('departamento')->nullable();
            $table->string('codigo_postal')->nullable();
            $table->string('pais')->nullable();
            $table->string('tipo_identificacion')->nullable();
            $table->string('numero_identificacion')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->date('fecha_ingreso')->nullable();
            $table->date('fecha_fin_contrato')->nullable();
            $table->enum('estado_laboral', ['activo', 'inactivo', 'licencia', 'retirado'])->default('activo');
            $table->enum('tipo_contrato', ['indefinido', 'temporal', 'contratista'])->default('indefinido');
            $table->enum('tipo_turno', ['diurno', 'nocturno', 'mixto', 'personalizado'])->default('diurno');
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('puesto_id')->nullable()->constrained('puestos')->nullOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('empleados')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('tipo_salario', ['mensual', 'por_hora', 'por_servicio'])->default('mensual');
            $table->decimal('monto_salario', 12, 2)->nullable();
            $table->decimal('tarifa_hora', 12, 2)->nullable();
            $table->string('contacto_emergencia_nombre')->nullable();
            $table->string('contacto_emergencia_telefono')->nullable();
            $table->string('contacto_emergencia_relacion')->nullable();
            $table->json('informacion_adicional')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['apellidos', 'nombres']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
