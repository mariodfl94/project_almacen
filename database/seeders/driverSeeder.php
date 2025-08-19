<?php

namespace Database\Seeders;

use App\Models\driver;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
class driverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      //                   $driver=driver::factory(20)->create();

    DB::table('drivers')->insert([
        'ci' => '8245698',
        'name' => 'Miguel Angel',
        'lastname' => 'Cordova Florea',
        'address' => 'Av. los Pinos 1036',
        'phone'=>'67986533',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);

    DB::table('drivers')->insert([
        'ci' => '9485653',
        'name' => 'Victor',
        'lastname' => 'Mamani',
        'address' => 'Porco 60',
        'phone'=>'76168058',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);
    DB::table('drivers')->insert([
        'ci' => '10152659',
        'name' => 'Pablo',
        'lastname' => 'Quispe Coro',
        'address' => 'A 19',
        'phone'=>'60473857',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);
    DB::table('drivers')->insert([
        'ci' => '10325698',
        'name' => 'Ricardo',
        'lastname' => 'Lopez Layme',
        'address' => 'Calle Brasil s/n',
        'phone'=>'71815742',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);

    DB::table('drivers')->insert([
        'ci' => '7895683',
        'name' => 'Marcos',
        'lastname' => 'Condori Fernandez',
        'address' => 'Kantumarca',
        'phone'=>'68459866',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);
    DB::table('drivers')->insert([
        'ci' => '7986651',
        'name' => 'Eleuterio',
        'lastname' => 'Chinchero',
        'address' => 'Circunvalacion n 365',
        'phone'=>'62285679',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);
    DB::table('drivers')->insert([
        'ci' => '10054877',
        'name' => 'josue',
        'lastname' => 'cardenas',
        'address' => 'hernandez 680',
        'phone'=>'76168654',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);

    DB::table('drivers')->insert([
        'ci' => '8796044',
        'name' => 'carlos',
        'lastname' => 'mamani cruz',
        'address' => 'boqueron 79',
        'phone'=>'72658954',
        'salary'=>'',
        //'description' => 'Area de pulperia',
    ]);
  
    }
}
