<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\driver>
 */
class driverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
          
            'ci'=> $this->faker->randomFloat(),
            'name'=> $this->faker->name(),
            'lastname'=> $this->faker->name(),
            'address'=>$this->faker->name(),
            'phone'=>$this->faker->randomFloat(),
            'salary'=>$this->faker->randomFloat(),
        
                ];
    }
}
