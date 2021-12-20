<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuthorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            //
            'name'=>$this->faker->firstName()." ".$this->faker->lastName(),
            'user_id'=>$this->faker->randomElement(User::all())->id
        ];
    }
}
