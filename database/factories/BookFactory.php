<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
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
            'name'=>$this->faker->sentence($this->faker->numberBetween(3,6)) ,
            'description'=>$this->faker->text ,
            'pages'=>$this->faker->randomNumber($this->faker->numberBetween(2,5)),
            'author_id'=>$this->faker->randomElement(Author::all())->id,
            'user_id'=>$this->faker->randomElement(User::all())->id
        ];
    }
}
