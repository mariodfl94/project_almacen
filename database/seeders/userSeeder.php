<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        User::create([

            'ci' => '987654321',
            'name' => 'victor',
            'surname' => 'condori',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'boqueron 82',
            'contacts' => '70458500',
            'email' => 'vitoor@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '123456789',

        ])->assignRole('Admin');


        User::create([

            'ci' => '6679640',
            'name' => 'david',
            'surname' => 'fajardo flores',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ])->assignRole('Almacenero');






        User::create([

            'ci' => '987654321',
            'name' => 'Edgar',
            'surname' => 'Callapino Fuertes',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Pedro',
            'surname' => 'Mamani Salas',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Ariel',
            'surname' => 'Fuertes Diaz',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Miguel',
            'surname' => 'Ayarachi Espinoza',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Javier',
            'surname' => 'Rios flores',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Ricardo',
            'surname' => 'Torres Torrez',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Edwin',
            'surname' => 'Fernandez Condori',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Jaime',
            'surname' => 'Fernandez Condori',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Jose Humberto',
            'surname' => 'Condori flores',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Hugo',
            'surname' => 'Flores Condori',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Osmar',
            'surname' => 'Manuel Vejarano',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Gladis',
            'surname' => 'Aldana Limachi',
           // 'sueldo' => '1800',
            'cargo' => 'Secretaria',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Josue',
            'surname' => 'Espinoza Garcia',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

            'ci' => '987654321',
            'name' => 'Daniel',
            'surname' => 'Daza Arequipa',
           // 'sueldo' => '1800',
            'cargo' => 'almacenero',
            'address' => 'la paz 778',
            'contacts' => '70458500',
            'email' => 'david@gmail.com',
            // 'email_verified_at'=>'victoor@gmail.com',
            'password' => '987654321',

        ]);
        User::create([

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

        //user::factory(90)->create();
    }
}
