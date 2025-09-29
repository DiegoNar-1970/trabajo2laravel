<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition()
    {
        return [
            'book_name' => $this->faker->sentence(3),
            'book_author_name' => $this->faker->name(),
            'book_price' => $this->faker->randomFloat(2, 1, 200),
            'book_stock' => $this->faker->numberBetween(0, 200),
            'book_status' => $this->faker->boolean(80),
        ];
    }
}
