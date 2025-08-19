<?php

namespace Database\Factories;
use App\Models\store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\area>
 */
class areaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
    
       return [
          
            'area'=> 'A1',
            'cant_max'=> '50',
            'cant_total'=> '100',
            'id_almacen'=>'1',
            'description'=> 'Area de mineral',
                ];
                
        
    }
}
/*
 return [
    'address' => $faker->streetAddress,
    'address2' => $faker->streetAddress,
    'name' => $faker->name,
    'last_name' => $faker->lastName,
    'phone' => $faker->phoneNumber,
    'user_id' => App\User::all()->random()->id,
    'postcode' => $faker->postcode,
    'city' => $faker->city,
    'country_id' => $country->id,
    'community_id' => $community->id, 
    'province_id' => $province->id,
    'dni' => $faker->unixTime,
    'company' => $faker->company,
    'area_id' => App\Area::all()->random()->id, 
  ];

*/