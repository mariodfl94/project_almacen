<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\brand;
use Illuminate\Support\Facades\DB;


class brandSeeder extends Seeder
{
    /** php artisan db:seed --class=categoriesSeeder 
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('brands')->insert([
            'brand' => 'ninguno',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Dewalt',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Makita',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Ryobi',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Stanley',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Ingco',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Bosch',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Einstell',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Total tools',
        ]);
        DB::table('brands')->insert([
            'brand' => '3m',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Toolsen',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Stihl',
        ]);

        /////////

        DB::table('brands')->insert([
            'brand' => 'Sofia',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Pil',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Omo',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Suprema',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Fino',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Kris',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Paloma',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Venado',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Nescafe',
        ]);
        DB::table('brands')->insert([
            'brand' => 'Ferrari',
        ]);
    }
}