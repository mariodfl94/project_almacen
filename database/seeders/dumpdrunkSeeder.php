<?php

namespace Database\Seeders;

use App\Models\dumpdrunk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class dumpdrunkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     *//*
       'plate'=> $this->faker->name(),
          'brand'=> $this->faker->name(),
          'color'=> $this->faker->name(),
          'model'=>$this->faker->name(),
          'capacity'=>$this->faker->randomFloat(),
          'id_chofer'=>driver::all()->random()->id,
      */
    public function run()
    {
        // $dumpdrunks=dumpdrunk::factory(20)->create();
        DB::table('dumpdrunks')->insert([
            'plate' => '4958kol',
            'brand' => 'chevrolet kodiak',
            'color' => 'azul',
            'model' => '2007',
            'capacity' => '7',
            'id_chofer' => '1',
            //'description' => 'Area de pulperia',
        ]);
        DB::table('dumpdrunks')->insert([
            'plate' => '5874moh',
            'brand' => 'Shacman',
            'color' => 'rojo',
            'model' => 'X 5000 2026',
            'capacity' => '7',
            'id_chofer' => '5',
            //'description' => 'Area de pulperia',
        ]);
        DB::table('dumpdrunks')->insert([
            'plate' => '22987lku',
            'brand' => 'chevrolet',
            'color' => 'blanco',
            'model' => '2013',
            'capacity' => '7',
            'id_chofer' => '3',
            //'description' => 'Area de pulperia',
        ]);
        DB::table('dumpdrunks')->insert([
            'plate' => '7854mjy',
            'brand' => 'chevrolet',
            'color' => 'rojo y blanco',
            'model' => 'FVZ Doble Troqué',
            'capacity' => '7',
            'id_chofer' => '4',
            //'description' => 'Area de pulperia',
        ]);
        DB::table('dumpdrunks')->insert([
            'plate' => '7341jjo',
            'brand' => 'Hyundai HD 270',
            'color' => 'blanco y negro',
            'model' => '2008',
            'capacity' => '8',
            'id_chofer' => '1',
            //'description' => 'Area de pulperia',
        ]);
        DB::table('dumpdrunks')->insert([
            'plate' => '95872pgw',
            'brand' => 'chevrolet',
            'color' => 'verde',
            'model' => '2013',
            'capacity' => '7',
            'id_chofer' => '2',
            //'description' => 'Area de pulperia',
        ]);
      
    }
}
