<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\area;

class areaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //  $area=area::factory(30)->create();
        DB::table('areas')->insert([
            'area' => 'A1',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'A2',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'A3',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);
        DB::table('areas')->insert([
            'area' => 'A4',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'B1',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'B2',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);
        DB::table('areas')->insert([
            'area' => 'B3',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'B4',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'C1',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);
        DB::table('areas')->insert([
            'area' => 'C2',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'C3',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'C4',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);
        DB::table('areas')->insert([
            'area' => 'D1',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'D2',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        DB::table('areas')->insert([
            'area' => 'D3',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);
        DB::table('areas')->insert([
            'area' => 'D4',
            'cant_max' => '50',
            'cant_total' => '100',
            'id_almacen' => '1',
            'description' => 'Area de mineral',
        ]);

        /////////////////////////////////



        DB::table('areas')->insert([
            'area' => 'Alimentos con vencimiento',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '2',
            'description' => 'Area de pulperia',
        ]);

        DB::table('areas')->insert([
            'area' => 'Coca',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '2',
            'description' => 'Area de pulperia',
        ]);
        DB::table('areas')->insert([
            'area' => 'Alimentos sin vencimiento ',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '2',
            'description' => 'Area de pulperia',
        ]);

        ///////////////////////////////
        
        DB::table('areas')->insert([
            'area' => 'Herramientas de mineria',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '3',
            'description' => 'Area de herramientas',
        ]);

        DB::table('areas')->insert([
            'area' => 'herramientas de planta',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '3',
            'description' => 'Area de herramientas',
        ]);

        DB::table('areas')->insert([
            'area' => 'Herramientas de corte y manuales',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '3',
            'description' => 'Area de herramientas',
        ]);

        DB::table('areas')->insert([
            'area' => 'Herramientas de mecánica automotriz',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '3',
            'description' => 'Area de herramientas',
        ]);

        DB::table('areas')->insert([
            'area' => 'Explosivos y otros',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '3',
            'description' => 'Area de herramientas',
        ]);
        DB::table('areas')->insert([
            'area' => 'Combustibles',
            'cant_max' => '3',
            'cant_total' => '5',
            'id_almacen' => '3',
            'description' => 'Area de herramientas',
        ]);

    }
}
