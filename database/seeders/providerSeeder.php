<?php

namespace Database\Seeders;

use App\Models\provider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class providerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //$provider=provider::factory(20)->create();
        /* return [
            
              //   'id'=> $this->faker->name(),
           /*      'name'=> $this->faker->name(),
             //    'id_almacen'=>store::all()->random()->id,
                 'nit'=> $this->faker->name(),
                 'address'=> $this->faker->name(),
                 'cell'=> $this->faker->randomNumber(),
                 'region'=> $this->faker->name(),
                 'eestatus'=> $this->faker->name(),                   ];*/
        DB::table('providers')->insert([
            'name' => 'Distribuidora Llanos',
            'address' => 'Bolivar 45',
            'cell' => '60452595',
            'region' => 'oruro',
            'estatus' => 'Disponible',
        ]);
        DB::table('providers')->insert([
            'name' => 'multiherramientas Bolivia',
            'address' => 'online',
            'cell' => '62873597',
            'region' => 'la paz',
            'estatus' => 'Disponible',
        ]);
        DB::table('providers')->insert([
            'name' => 'Colorshop Bolivia',
            'address' => 'La paz',
            'cell' => '6298745',
            'region' => 'la paz',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'Aurelio TR',
            'address' => 'bolivar 54',
            'cell' => '76859941',
            'region' => 'Santa cruz',
            'estatus' => 'disponible',
        ]);
        DB::table('providers')->insert([
            'name' => 'Garcia Importaciones',
            'address' => 'circumbalacion 530',
            'cell' => '76915835',
            'region' => 'Santa cruz',
            'estatus' => 'Disponible',
        ]);
        DB::table('providers')->insert([
            'name' => 'Dewalt Milwaukee',
            'address' => ' Calle Rene Moreno Nro. 579',
            'cell' => '71163598',
            'region' => 'Santa Cruz',
            'estatus' => 'Disponible',
        ]);
        DB::table('providers')->insert([
            'name' => 'roque roque',
            'address' => 'lanza 691',
            'cell' => '63205398',
            'region' => 'oruro',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'domo importaciones',
            'address' => 'tercer anillo',
            'cell' => '73287781',
            'region' => 'Santa Cruz',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'Juan Chavarria',
            'address' => 'costa rica 5',
            'cell' => '74186525',
            'region' => 'potosi',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'Distribuidora Zafiro',
            'address' => '',
            'cell' => '74186525',
            'region' => 'La paz',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'UYUSTOOLS',
            'address' => 'calle uruguay 968',
            'cell' => '63334982',
            'region' => 'oruro',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'Distribuidora corona',
            'address' => 'Calle Turuguapa # 2330',
            'cell' => '64911757',
            'region' => 'Cochabamba',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'Miguel Ferrer',
            'address' => 'avenida 6 de Agosto',
            'cell' => '74947452',
            'region' => 'Santa Cruz',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'ferreteria',
            'address' => 'Av. la bandera 546',
            'cell' => '63636386',
            'region' => 'potosi',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'ferreteria',
            'address' => 'Av la bandera 700',
            'cell' => '69358741',
            'region' => 'potosi',
            'estatus' => '7',
        ]);
        DB::table('providers')->insert([
            'name' => 'barraca',
            'address' => 'Av la bandera 786',
            'cell' => '75856944',
            'region' => 'potosi',
            'estatus' => '7',
        ]);
    }
}
