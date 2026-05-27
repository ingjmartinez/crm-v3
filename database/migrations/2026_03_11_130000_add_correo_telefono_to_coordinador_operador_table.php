<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('coordinador_operador')) {
            return;
        }

        if (!Schema::hasColumn('coordinador_operador', 'correo')) {
            Schema::table('coordinador_operador', function (Blueprint $table) {
                $table->string('correo', 150)->nullable()->after('apellido');
            });
        }

        if (!Schema::hasColumn('coordinador_operador', 'telefono')) {
            Schema::table('coordinador_operador', function (Blueprint $table) {
                $table->unsignedBigInteger('telefono')->nullable()->after('cedula');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('coordinador_operador')) {
            return;
        }

        Schema::table('coordinador_operador', function (Blueprint $table) {
            if (Schema::hasColumn('coordinador_operador', 'correo')) {
                $table->dropColumn('correo');
            }

            if (Schema::hasColumn('coordinador_operador', 'telefono')) {
                $table->dropColumn('telefono');
            }
        });
    }
};
