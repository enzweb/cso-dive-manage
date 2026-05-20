<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kit_audit_lines')) {
            return;
        }

        Schema::create('kit_audit_lines', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('kit_audit_id');
            $table->enum('item_type', ['model','accessory','consumable','component']);
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('expected_qty')->default(0);
            $table->unsignedInteger('actual_qty')->default(0);
            $table->enum('status', ['match','missing','extra','mismatch','confirmed','resolved'])->default('match');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['kit_audit_id', 'item_type']);

            // Foreign keys
            $table->foreign('kit_audit_id')->references('id')->on('kit_audits')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kit_audit_lines');
    }
};
