<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('detalles_planilla', function (Blueprint $table) {
            $table->decimal('adelantos', 12, 2)->default(0)->after('deducciones');
        });
    }

    public function down(): void
    {
        Schema::table('detalles_planilla', function (Blueprint $table) {
            $table->dropColumn('adelantos');
        });
    }
};
