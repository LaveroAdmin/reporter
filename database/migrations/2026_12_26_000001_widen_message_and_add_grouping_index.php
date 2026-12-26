<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connection = config('admin.database.connection') ?: config('database.default');
        $tableName = config('admin.extensions.reporter.table_name', 'laravel_exceptions');
        $schema = Schema::connection($connection);

        if (!$schema->hasTable($tableName)) {
            return;
        }

        $schema->table($tableName, function (Blueprint $table) use ($schema, $tableName) {
            if ($schema->hasColumn($tableName, 'message')) {
                try {
                    $table->text('message')->nullable()->change();
                } catch (\Throwable) {
                    // Ignore when schema change requires DBAL on older Laravel setups.
                }
            }

            if ($schema->hasColumn($tableName, 'fingerprint') && $schema->hasColumn($tableName, 'status')) {
                try {
                    $table->index(['fingerprint', 'status'], 'exceptions_fingerprint_status_index');
                } catch (\Throwable) {
                    // Index already exists.
                }
            }
        });
    }

    public function down(): void
    {
        $connection = config('admin.database.connection') ?: config('database.default');
        $tableName = config('admin.extensions.reporter.table_name', 'laravel_exceptions');
        $schema = Schema::connection($connection);

        if (!$schema->hasTable($tableName)) {
            return;
        }

        $schema->table($tableName, function (Blueprint $table) {
            try {
                $table->dropIndex('exceptions_fingerprint_status_index');
            } catch (\Throwable) {
            }
        });
    }
};
