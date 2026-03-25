<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $clockIn = fake()->dateTimeBetween('-3 months', 'now');

        return [
            'user_id' => User::factory(),
            'clock_in' => $clockIn,
            'clock_out' => fake()->optional(0.8)->dateTimeBetween($clockIn, (clone $clockIn)->modify('+8 hours')),
        ];
    }
}
