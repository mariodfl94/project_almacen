<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class store extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('stores')->insert([
            'name' => 'mineria',
            'space' => '5000',
            'cantarea' => '1',
            'description' => '1',
        ]);

      DB::table('stores')->insert([
            'name' => 'pulperia',
            'space' => '2000',
            'cantarea' => '7',
            'description' => '1',
        ]);
        
        DB::table('stores')->insert([
            'name' => 'herramientas',
            'space' => '1000',
            'cantarea' => '9',
            'description' => '9',
        ]);
    }
}
