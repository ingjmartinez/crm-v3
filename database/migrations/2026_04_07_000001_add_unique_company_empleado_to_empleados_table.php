<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('empleados') || $this->indexExists('empleados_company_empleado_unique')) {
            return;
        }

        if ($this->indexExists('empleados_empleadoid_companyid_unique')) {
            return;
        }

        Schema::table('empleados', function (Blueprint $table) {
            $table->unique(['companyid', 'empleadoid'], 'empleados_company_empleado_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('empleados') || !$this->indexExists('empleados_company_empleado_unique')) {
            return;
        }

        Schema::table('empleados', function (Blueprint $table) {
            $table->dropUnique('empleados_company_empleado_unique');
        });
    }

    private function indexExists(string $indexName): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'empleados')
            ->where('INDEX_NAME', $indexName)
            ->exists();
    }
};
