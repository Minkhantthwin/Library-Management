<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Borrow>
 */
class BorrowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $borrowedAt = fake()->dateTimeBetween('-6 months', 'now');
        $dueDate = (clone $borrowedAt)->modify('+14 days');

        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'borrowed_at' => $borrowedAt,
            'due_date' => $dueDate,
            'returned_at' => null,
            'status' => 'borrowed',
            'notes' => null,
        ];
    }

    public function returned(): static
    {
        return $this->state(fn (array $attributes) => [
            'returned_at' => fake()->dateTimeBetween($attributes['borrowed_at'], 'now'),
            'status' => 'returned',
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'borrowed_at' => fake()->dateTimeBetween('-3 months', '-1 month'),
            'due_date' => fake()->dateTimeBetween('-1 month', '-1 day'),
            'returned_at' => null,
            'status' => 'overdue',
        ]);
    }
}
