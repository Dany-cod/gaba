<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detalles_planilla', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planilla_id')->constrained('planillas')->cascadeOnDelete();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->decimal('salario_base', 12, 2)->default(0);
            $table->decimal('horas_extras', 12, 2)->default(0);
            $table->decimal('bonificaciones', 12, 2)->default(0);
            $table->decimal('viaticos', 12, 2)->default(0);
            $table->decimal('deducciones', 12, 2)->default(0);
            $table->decimal('salario_neto', 12, 2)->default(0);
            $table->json('detalle_calculos')->nullable();
            $table->timestamps();

            $table->unique(['planilla_id', 'empleado_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_planilla');
    }
};
