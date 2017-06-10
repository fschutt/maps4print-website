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
        $berlin_style = new \App\MapStyle([
            'name' => 'map_styles.berlin',
            'description' => 'map_styles.berlin_desc',
            'scale_min' => 5000,
            'scale_max' => 15000,
            'preview_image_url' => 'img/maps/geodressing/berlin_10K.jpg',
            'street_index_allowed' => false,
            'hill_shading_allowed' => false,
            'height_contours_allowed' => false,
        ]);

        $berlin_style->save();

        // Vienna map style
        $vienna_style = new \App\MapStyle([
            'name' => 'map_styles.vienna',
            'description' => 'map_styles.vienna_desc',
            'scale_min' => 15000,
            'scale_max' => 25000,
            'preview_image_url' => 'img/maps/geodressing/vienna_20K.jpg',
            'street_index_allowed' => false,
            'hill_shading_allowed' => false,
            'height_contours_allowed' => false,
        ]);

        $vienna_style->save();

        // Vienna map style
        $new_york_style = new \App\MapStyle([
            'name' => 'map_styles.new_york',
            'description' => 'map_styles.new_york_desc',
            'scale_min' => 25000,
            'scale_max' => 60000,
            'preview_image_url' => 'img/maps/geodressing/new_york_50K.jpg',
            'street_index_allowed' => false,
            'hill_shading_allowed' => false,
            'height_contours_allowed' => false,
        ]);

        $new_york_style->save();

        // Infographic map style
        $info_blue_style = new \App\MapStyle([
            'name' => 'map_styles.info_blue',
            'description' => 'map_styles.info_blue_desc',
            'scale_min' => 500000,
            'scale_max' => 1000000,
            'preview_image_url' => 'img/maps/geodressing/infographic_blue_750K.jpg',
            'street_index_allowed' => false,
            'hill_shading_allowed' => false,
            'height_contours_allowed' => false,
        ]);

        $info_blue_style->save();

        // Infographic map style
        $cycle_outdoors = new \App\MapStyle([
            'name' => 'map_styles.cycle_outdoors',
            'description' => 'map_styles.cycle_outdoors_desc',
            'scale_min' => 150000,
            'scale_max' => 300000,
            'preview_image_url' => 'img/maps/geodressing/cycling_outdoors_250K.jpg',
            'street_index_allowed' => false,
            'hill_shading_allowed' => false,
            'height_contours_allowed' => false,
        ]);

        $cycle_outdoors->save();

        // Swiss mountain map style
        $swiss_mountain_style = new \App\MapStyle([
            'name' => 'map_styles.swiss_mountains',
            'description' => 'map_styles.swiss_mountains_desc',
            'scale_min' => 150000,
            'scale_max' => 250000,
            'preview_image_url' => 'img/maps/geodressing/swiss_mountains_200K.jpg',
            'street_index_allowed' => false,
            'hill_shading_allowed' => false,
            'height_contours_allowed' => false,
        ]);

        $swiss_mountain_style->save();

        // London map style
        $london_style = new \App\MapStyle([
            'name' => 'map_styles.london',
            'description' => 'map_styles.london_desc',
            'scale_min' => 5000,
            'scale_max' => 15000,
            'preview_image_url' => 'img/maps/geodressing/london_10K.jpg',
            'street_index_allowed' => false,
            'hill_shading_allowed' => false,
            'height_contours_allowed' => false,
        ]);

        $london_style->save();
    }
}
