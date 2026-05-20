<?php

use Illuminate\Database\Migrations\Migration;

class CreateInspectionUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inspection_user', function ($table) {
            $table->integer('inspection_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->engine = 'InnoDB';
            $table->primary(['inspection_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('inspection_user');
    }
}
