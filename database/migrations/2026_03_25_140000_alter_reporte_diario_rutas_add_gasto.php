<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reporte_diario_rutas') || Schema::hasColumn('reporte_diario_rutas', 'gasto')) {
            return;
        }

        Schema::table('reporte_diario_rutas', function (Blueprint $table) {
            $table->decimal('gasto', 12, 2)->default(0)->after('procesado');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('reporte_diario_rutas') || !Schema::hasColumn('reporte_diario_rutas', 'gasto')) {
            return;
        }

        Schema::table('reporte_diario_rutas', function (Blueprint $table) {
            $table->dropColumn('gasto');
        });
    }
};
