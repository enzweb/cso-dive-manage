<?php

use Illuminate\Database\Migrations\Migration;

class CreateInspectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inspections', function ($table) {
            $table->increments('id');
            $table->dateTime('date');
            $table->integer('location_id')->unsigned()->nullable();
            $table->integer('category_id')->unsigned()->nullable();
            $table->string('type')->index(); // requalification | visuelle
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('inspections');
    }
}
