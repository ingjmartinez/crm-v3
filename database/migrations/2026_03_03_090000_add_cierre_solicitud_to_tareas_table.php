<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tareas')) {
            return;
        }

        if (!Schema::hasColumn('tareas', 'cierre_solicitado_at')) {
            Schema::table('tareas', function (Blueprint $table) {
                $table->timestamp('cierre_solicitado_at')->nullable()->after('fecha_completada');
            });
        }

        if (!Schema::hasColumn('tareas', 'cierre_solicitado_por')) {
            Schema::table('tareas', function (Blueprint $table) {
                $table->unsignedBigInteger('cierre_solicitado_por')->nullable()->after('cierre_solicitado_at');

                $table->foreign('cierre_solicitado_por')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('tareas')) {
            return;
        }

        Schema::table('tareas', function (Blueprint $table) {
            if (Schema::hasColumn('tareas', 'cierre_solicitado_por')) {
                $table->dropForeign(['cierre_solicitado_por']);
                $table->dropColumn('cierre_solicitado_por');
            }

            if (Schema::hasColumn('tareas', 'cierre_solicitado_at')) {
                $table->dropColumn('cierre_solicitado_at');
            }
        });
    }
};
