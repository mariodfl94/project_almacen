<?php

namespace Database\Factories;

use App\Models\driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class dumpdrunkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
          
            'plate'=> $this->faker->name(),
            'brand'=> $this->faker->name(),
            'color'=> $this->faker->name(),
            'model'=>$this->faker->name(),
            'capacity'=>$this->faker->randomFloat(),
            'id_chofer'=>driver::all()->random()->id,
        
                ];
    }
}
