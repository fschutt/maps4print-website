<?php

use Illuminate\Database\Seeder;

class MapStylesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Production map styles for seeding
        // Every style should be registered here

        // Munich map style
        $munich_style = new \App\MapStyle([
            'name' => 'map_styles.munich',
            'description' => 'map_styles.munich_desc',
            'scale_min' => 5000,
            'scale_max' => 10000,
            'preview_image_url' => 'img/maps/example-image-do-not-use-in-prod.jpg',
        ]);

        $munich_style->save();
    }
}
