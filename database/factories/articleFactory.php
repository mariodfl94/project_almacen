<?php

namespace Database\Factories;

use App\Models\area;
use App\Models\brand;
use App\Models\category;
use App\Models\state;


use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\article>
 */
class articleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
          
            'name'=> $this->faker->name(),
            'price'=> $this->faker->phoneNumber(),
            'stock'=> $this->faker->name(),
            'id_area'=>area::all()->random()->id,
            'id_status'=>state::all()->random()->id,
            'id_brand'=>brand::all()->random()->id,
            'id_category'=>category::all()->random()->id,
            'description'=> $this->faker->name(),
                ];
    }
}
