<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('page_permissions', function (Blueprint $table) {
            // Only add the column if it DOES NOT exist
            if (!Schema::hasColumn('page_permissions', 'permission_level')) {
                $table->enum('permission_level', ['view', 'edit'])
                    ->notNull()
                    ->default('edit')
                    ->after('page');
            }
        });
    }
    public function down()
    {
        Schema::table('page_permissions', function (Blueprint $table) {
            $table->dropColumn('permission_level');
        });
    }
};
