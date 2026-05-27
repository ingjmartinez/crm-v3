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

        if (!Schema::hasColumn('tareas', 'adjunto_path')) {
            Schema::table('tareas', function (Blueprint $table) {
                $table->string('adjunto_path')->nullable()->after('descripcion');
            });
        }

        if (!Schema::hasColumn('tareas', 'adjunto_nombre')) {
            Schema::table('tareas', function (Blueprint $table) {
                $table->string('adjunto_nombre')->nullable()->after('adjunto_path');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('tareas')) {
            return;
        }

        Schema::table('tareas', function (Blueprint $table) {
            if (Schema::hasColumn('tareas', 'adjunto_path')) {
                $table->dropColumn('adjunto_path');
            }

            if (Schema::hasColumn('tareas', 'adjunto_nombre')) {
                $table->dropColumn('adjunto_nombre');
            }
        });
    }
};
