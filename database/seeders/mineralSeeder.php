<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class mineralSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('minerals')->insert([
        'name' => 'Antimonio','sigla' => 'Sb',  'color' => 'plomo','description' => '',
        ]);
        DB::table('minerals')->insert([
            'name' => 'Asufre','sigla' => 'Zn',  'color' => 'naranja','description' => '',
        ]);
        DB::table('minerals')->insert([
            'name' => 'plomo','sigla' => 'Pb',  'color' => 'plomo','description' => '',
        ]);
    
   
    }
}
