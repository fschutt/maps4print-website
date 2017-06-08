<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maps', function (Blueprint $table) {
            $table->increments('id')->unique();
            $table->string('nice_name');
            $table->float('center_x_deg');
            $table->float('center_y_deg');
            $table->integer('width_mm');
            $table->integer('height_mm');
            $table->integer('scale');
            $table->enum('status', array('BEFORE_ORDERING', 'ORDERED', 'IN_QUEUE', 'PROCESSING', 'UNDER_REVIEW','WAITING_FOR_PAYMENT', 'ARCHIVED'));   
            $table->integer('services_id'); /* for joining on services */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maps');
    }
}
