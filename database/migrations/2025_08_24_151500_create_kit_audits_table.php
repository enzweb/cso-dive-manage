<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kit_audits')) {
            return;
        }

        Schema::create('kit_audits', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('kit_id');
            $table->unsignedInteger('performed_by')->nullable();
            $table->enum('status', ['draft', 'in_progress', 'completed'])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('kit_id');
            $table->index('performed_by');

            // Foreign keys
            $table->foreign('kit_id')->references('id')->on('kits')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kit_audits');
    }
};
