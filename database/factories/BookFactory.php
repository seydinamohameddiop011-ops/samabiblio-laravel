<?php

namespace Database\Factories;

use App\Models\{Author, Category};
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = \App\Models\Book::class;

    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->words(3, true)),
            'isbn' => fake()->unique()->isbn13(),
            'copies' => fake()->numberBetween(1, 4),
            'category_id' => Category::inRandomOrder()->value('id'),
            'author_id' => Author::inRandomOrder()->value('id'),
        ];
    }
}