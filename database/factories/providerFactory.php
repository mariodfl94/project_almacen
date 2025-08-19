<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\provider>
 */
class providerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
          
         //   'id'=> $this->faker->name(),
            'name'=> $this->faker->name(),
        //    'id_almacen'=>store::all()->random()->id,
            'nit'=> $this->faker->name(),
            'address'=> $this->faker->name(),
            'cell'=> $this->faker->randomNumber(),
            'region'=> $this->faker->name(),
            'estatus'=> $this->faker->name(),

                ];
    }
}
