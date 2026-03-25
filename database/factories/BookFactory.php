<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalCopies = fake()->numberBetween(1, 10);

        return [
            'title' => fake()->sentence(3),
            'isbn' => fake()->unique()->isbn13(),
            'description' => fake()->optional()->paragraph(),
            'author_id' => Author::factory(),
            'category_id' => Category::factory(),
            'publisher' => fake()->optional()->company(),
            'published_year' => fake()->optional()->year(),
            'total_copies' => $totalCopies,
            'available_copies' => fake()->numberBetween(0, $totalCopies),
            'cover_image' => null,
        ];
    }
}
