<?php

namespace Database\Factories;

use App\Models\article;


use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
          
            'vencity'=> $this->faker->name(),
            'extend'=> $this->faker->phoneNumber(),
          
            'group'=> $this->faker->name(),
            'id_article'=>article::all()->random()->id,   ];
    }
}
