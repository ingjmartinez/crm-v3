<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rutas') || Schema::hasColumn('rutas', 'empresa')) {
            return;
        }

        Schema::table('rutas', function (Blueprint $table) {
            $table->string('empresa', 30)->nullable();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('rutas') || !Schema::hasColumn('rutas', 'empresa')) {
            return;
        }

        Schema::table('rutas', function (Blueprint $table) {
            $table->dropColumn('empresa');
        });
    }
};
