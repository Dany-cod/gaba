<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('horarios_empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->foreignId('turno_id')->constrained('turnos')->cascadeOnDelete();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->boolean('es_principal')->default(true);
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->unique(['empleado_id', 'turno_id', 'fecha_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios_empleados');
    }
};
