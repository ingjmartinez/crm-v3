<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tecnologia_solicitudes')) {
            return;
        }

        if (!Schema::hasColumn('tecnologia_solicitudes', 'progreso')) {
            Schema::table('tecnologia_solicitudes', function (Blueprint $table) {
                $table->unsignedTinyInteger('progreso')->default(0)->after('estado');
            });
        }

        if (!Schema::hasColumn('tecnologia_solicitudes', 'cierre_solicitado_at')) {
            Schema::table('tecnologia_solicitudes', function (Blueprint $table) {
                $table->timestamp('cierre_solicitado_at')->nullable()->after('detalle_solucion');
            });
        }

        if (!Schema::hasColumn('tecnologia_solicitudes', 'cierre_solicitado_por')
            && !Schema::hasColumn('tecnologia_solicitudes', 'cierre_solicitado_por_id')) {
            Schema::table('tecnologia_solicitudes', function (Blueprint $table) {
                $table->foreignId('cierre_solicitado_por')->nullable()->after('cierre_solicitado_at')->constrained('users')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('tecnologia_solicitudes', 'cerrado_por')
            && !Schema::hasColumn('tecnologia_solicitudes', 'cerrado_por_id')) {
            Schema::table('tecnologia_solicitudes', function (Blueprint $table) {
                $table->foreignId('cerrado_por')->nullable()->after('resuelto_at')->constrained('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('tecnologia_solicitudes')) {
            return;
        }

        Schema::table('tecnologia_solicitudes', function (Blueprint $table) {
            if (Schema::hasColumn('tecnologia_solicitudes', 'cerrado_por')) {
                $table->dropConstrainedForeignId('cerrado_por');
            }

            if (Schema::hasColumn('tecnologia_solicitudes', 'cierre_solicitado_por')) {
                $table->dropConstrainedForeignId('cierre_solicitado_por');
            }

            if (Schema::hasColumn('tecnologia_solicitudes', 'cierre_solicitado_at')) {
                $table->dropColumn('cierre_solicitado_at');
            }

            if (Schema::hasColumn('tecnologia_solicitudes', 'progreso')) {
                $table->dropColumn('progreso');
            }
        });
    }
};
