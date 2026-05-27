<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reporte_diario_rutas')) {
            return;
        }

        if (!Schema::hasColumn('reporte_diario_rutas', 'comprobante_entregado_path')) {
            Schema::table('reporte_diario_rutas', function (Blueprint $table) {
                $table->longText('comprobante_entregado_path')->nullable()->after('observacion');
            });
        }

        if (!Schema::hasColumn('reporte_diario_rutas', 'comprobante_diferencia_path')) {
            Schema::table('reporte_diario_rutas', function (Blueprint $table) {
                $table->longText('comprobante_diferencia_path')->nullable()->after('comprobante_entregado_path');
            });
        }

        if (!Schema::hasColumn('reporte_diario_rutas', 'enviado_operador_at')) {
            Schema::table('reporte_diario_rutas', function (Blueprint $table) {
                $table->timestamp('enviado_operador_at')->nullable()->after('comprobante_diferencia_path');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('reporte_diario_rutas')) {
            return;
        }

        foreach (['comprobante_entregado_path', 'comprobante_diferencia_path', 'enviado_operador_at'] as $column) {
            if (Schema::hasColumn('reporte_diario_rutas', $column)) {
                Schema::table('reporte_diario_rutas', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
