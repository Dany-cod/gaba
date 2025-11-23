<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alertas_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('almacen_id')->nullable()->constrained('almacenes')->nullOnDelete();
            $table->enum('tipo_alerta', ['stock_minimo', 'stock_maximo', 'vencimiento', 'rotacion_lenta']);
            $table->decimal('valor_referencia', 12, 2)->nullable();
            $table->date('fecha_objetivo')->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamp('fecha_notificacion')->nullable();
            $table->json('metadatos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertas_inventario');
    }
};
