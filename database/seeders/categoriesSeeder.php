<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\category;
use Illuminate\Support\Facades\DB;

class categoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            'categories' => 'llaves',
        ]);
        DB::table('categories')->insert([
            'categories' => 'medicion',
        ]);
        DB::table('categories')->insert([
            'categories' => 'tierra',
        ]);
        DB::table('categories')->insert([
            'categories' => 'metales',
        ]);
        DB::table('categories')->insert([
            'categories' => 'soldadura',
        ]);
        DB::table('categories')->insert([
            'categories' => 'sujecion y union',
        ]);
        DB::table('categories')->insert([
            'categories' => 'corte',
        ]);
        DB::table('categories')->insert([
            'categories' => 'enbasado',
        ]);
        DB::table('categories')->insert([
            'categories' => 'frutas',
        ]);
        DB::table('categories')->insert([
            'categories' => 'frutas',
        ]);
        DB::table('categories')->insert([
            'categories' => 'frutas',
        ]);
        DB::table('categories')->insert([
            'categories' => 'frutas',
        ]);
        DB::table('categories')->insert([
            'categories' => 'frutas',
        ]);
    }
}

