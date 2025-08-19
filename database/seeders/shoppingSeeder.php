<?php

namespace Database\Seeders;

use App\Models\shopping;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class shoppingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // $shopping=shopping::factory(20)->create();
       shopping::create([

        'ci' => '987654321',
        'name' => 'Marcos',
        'surname' => 'Galindo Pozo',
       // 'sueldo' => '1800',
        'cargo' => 'Ayudante',
        'address' => 'la paz 778',
        'contacts' => '70458500',
        'email' => 'david@gmail.com',
        // 'email_verified_at'=>'victoor@gmail.com',
        'password' => '987654321',

    ]);
    }
}
