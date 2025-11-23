<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('almacenes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('codigo', 20)->unique();
            $table->string('tipo')->default('principal');
            $table->string('direccion')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('departamento')->nullable();
            $table->string('pais')->nullable();
            $table->string('telefono')->nullable();
            $table->foreignId('responsable_id')->nullable()->constrained('empleados')->nullOnDelete();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->unique(['nombre', 'ciudad']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('almacenes');
    }
};
