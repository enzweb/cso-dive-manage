<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kits_components')) {
            return;
        }
        Schema::create('kits_components', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('kit_id');
            $table->unsignedInteger('component_id');
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->foreign('kit_id')->references('id')->on('kits')->onDelete('cascade');
            $table->foreign('component_id')->references('id')->on('components')->onDelete('cascade');

            $table->unique(['kit_id', 'component_id'], 'kits_components_unique');
            $table->index(['kit_id']);
            $table->index(['component_id']);
            $table->engine = 'InnoDB';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kits_components');
    }
};
