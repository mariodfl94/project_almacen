<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\area;
use App\Models\brand;
use App\Models\category;
use App\Models\state;
use App\Models\store;
class DatabaseSeeder extends Seeder
{
    /** php artisan db:seed --class=storeSeeder
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        
        //llamaa a factories
       $this->call(roleSeeder::class);
     /*  $this->call(area::class);
       $this->call(brand::class);
       
       $this->call(category::class);
       $this->call(state::class);
   */
 
         //   $this->call([store::class,   ]);
//store::factory(3)->create();
//area::factory(5)->create();
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
