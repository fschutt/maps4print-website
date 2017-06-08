<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMapStylesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('map_styles', function (Blueprint $table) {
            $table->increments('id')->unique();
            $table->string('name');        // does not actually hold the name, only a reference to
            $table->string('description'); // the translation file (ex. "map_styles.map_munich_name")
            $table->integer('scale_min');  // same for description
            $table->integer('scale_max');
            $table->string('preview_image_url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('map_styles');
    }
}
