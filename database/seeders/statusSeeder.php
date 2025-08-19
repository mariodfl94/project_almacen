<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\state;
use Illuminate\Support\Facades\DB;


class statusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {   DB::table('states')->insert([
        'state' => 'disponible',
    ]);
    DB::table('states')->insert([
        'state' => 'ocupado',
    ]);
    DB::table('states')->insert([
        'state' => 'vencido',
    ]);
    DB::table('states')->insert([
        'state' => 'defectuoso',
    ]);
    DB::table('states')->insert([
        'state' => 'no existente',
    ]);
    }
}
