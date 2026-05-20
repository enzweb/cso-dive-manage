<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'inventory_no')) {
                $table->integer('inventory_no')->nullable()->after('asset_tag');
            }
        });

        // Add composite unique index (model_id, inventory_no)
        Schema::table('assets', function (Blueprint $table) {
            $table->unique(['model_id', 'inventory_no'], 'assets_model_inventory_unique');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Drop unique index first, then column
            $table->dropUnique('assets_model_inventory_unique');
        });

        Schema::table('assets', function (Blueprint $table) {
            if (Schema::hasColumn('assets', 'inventory_no')) {
                $table->dropColumn('inventory_no');
            }
        });
    }
};
