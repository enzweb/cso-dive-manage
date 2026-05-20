<?php

use Illuminate\Database\Migrations\Migration;

class CreateAssetInspectionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_inspection', function ($table) {
            $table->integer('asset_id')->unsigned();
            $table->integer('inspection_id')->unsigned();
            $table->engine = 'InnoDB';
            $table->primary(['asset_id', 'inspection_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('asset_inspection');
    }
}
