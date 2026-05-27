<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('procesos_departamento')) {
            return;
        }

        if (!Schema::hasColumn('procesos_departamento', 'proceso_base')) {
            Schema::table('procesos_departamento', function (Blueprint $table) {
                $table->string('proceso_base', 150)->nullable()->after('departamento');
            });
        }

        if (!$this->indexExists('procesos_departamento_base_idx')) {
            Schema::table('procesos_departamento', function (Blueprint $table) {
                $table->index(['departamento', 'proceso_base'], 'procesos_departamento_base_idx');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('procesos_departamento')) {
            return;
        }

        Schema::table('procesos_departamento', function (Blueprint $table) {
            if ($this->indexExists('procesos_departamento_base_idx')) {
                $table->dropIndex('procesos_departamento_base_idx');
            }

            if (Schema::hasColumn('procesos_departamento', 'proceso_base')) {
                $table->dropColumn('proceso_base');
            }
        });
    }

    private function indexExists(string $indexName): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'procesos_departamento')
            ->where('INDEX_NAME', $indexName)
            ->exists();
    }
};
