<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ajustes_planilla_empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->foreignId('concepto_planilla_id')->constrained('conceptos_planilla')->cascadeOnDelete();
            $table->decimal('monto', 12, 2);
            $table->enum('frecuencia', ['unico', 'mensual', 'quincenal', 'semanal']);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['empleado_id', 'concepto_planilla_id'], 'ajustes_planilla_emp_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajustes_planilla_empleados');
    }
};
