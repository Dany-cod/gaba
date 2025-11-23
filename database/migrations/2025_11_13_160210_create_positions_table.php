<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('puestos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->constrained('departamentos')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('codigo', 15)->unique();
            $table->enum('tipo_salario', ['mensual', 'por_hora', 'por_contrato'])->default('mensual');
            $table->decimal('salario_base', 12, 2)->nullable();
            $table->integer('horas_semanales')->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();

            $table->unique(['departamento_id', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('puestos');
    }
};
