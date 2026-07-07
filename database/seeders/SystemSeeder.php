<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('system')->insert([
            ['key' => 'crm_version', 'value' => '1.0.0'],
            ['key' => 'woocommerce_version', 'value' => '1.0.0'],
        ]);

    }
}
