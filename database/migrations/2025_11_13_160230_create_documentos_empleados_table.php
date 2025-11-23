<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documentos_empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->string('tipo_documento');
            $table->string('numero_documento')->nullable();
            $table->string('titulo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('ruta_archivo')->nullable();
            $table->date('fecha_emision')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->enum('estado', ['vigente', 'vencido', 'en_revision'])->default('vigente');
            $table->json('metadatos')->nullable();
            $table->timestamps();

            $table->index(['empleado_id', 'tipo_documento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos_empleados');
    }
};
