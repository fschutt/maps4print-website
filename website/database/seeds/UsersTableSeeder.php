<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Test user for normal accounts
        $normal_user = new \App\User([
            'email' => "felix.schuett@maps4print.com",
            'name' => "Mr. Test",
            'password' => bcrypt(str_random(10)),
        ]);

        $normal_user->save();
    }
}
