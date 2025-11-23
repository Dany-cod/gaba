<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conceptos_planilla', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->enum('tipo', ['ingreso', 'deduccion', 'aporte'])->default('ingreso');
            $table->boolean('es_fijo')->default(false);
            $table->boolean('es_editable')->default(true);
            $table->boolean('aplica_bonificacion')->default(false);
            $table->boolean('aplica_descuento')->default(false);
            $table->decimal('valor_por_defecto', 12, 2)->nullable();
            $table->json('metadatos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conceptos_planilla');
    }
};
