<?php

namespace Database\Factories;

use App\Models\article;
use App\Models\provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\shopping>
 */
class shoppingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
          
            'date'=> $this->faker->name(),
            'price_un'=> $this->faker->phoneNumber(),
            'id_article'=>article::all()->random()->id,
            'id_provider'=>provider::all()->random()->id,
            'description'=> $this->faker->name(),
                ];
    }
}
