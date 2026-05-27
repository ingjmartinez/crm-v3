<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reporte_diario_rutas') || Schema::hasColumn('reporte_diario_rutas', 'serial_ruta')) {
            return;
        }

        Schema::table('reporte_diario_rutas', function (Blueprint $table) {
            $table->string('serial_ruta', 20)->nullable()->after('fecha');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('reporte_diario_rutas') || !Schema::hasColumn('reporte_diario_rutas', 'serial_ruta')) {
            return;
        }

        Schema::table('reporte_diario_rutas', function (Blueprint $table) {
            $table->dropColumn('serial_ruta');
        });
    }
};
