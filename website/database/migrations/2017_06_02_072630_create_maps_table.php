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
    public function up() {
        Schema::create('maps', function (Blueprint $table) {
            $table->increments('id')->unique();
            $table->integer('order_id');
            $table->integer('map_style_id');
            $table->string('nice_name');
            $table->float('center_x_deg');
            $table->float('center_y_deg');
            $table->integer('width_mm');
            $table->integer('height_mm');
            $table->integer('scale');
            $table->boolean('has_street_index');
            $table->boolean('has_hill_shading');
            $table->boolean('has_height_contours');
            $table->string('status');
            $table->string('label_density');
            $table->string('symbol_set');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists('maps');
    }
}
