<?php

namespace Database\Seeders;

use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DBSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now()->toDateTimeString();

        // example agent
        DB::table('bt_scorebord_agent')->insert([
            'name' => 'Example Agent',
            'active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // example product
        DB::table('bt_scorebord_product')->insert([
            'name' => 'Example Product',
            'active' => true,
            'multiplier' => 1,
            'order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}