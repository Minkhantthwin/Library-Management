<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            AuthorSeeder::class,
            CategorySeeder::class,
        ]);

        // Create student users
        User::factory(10)->create();

        $this->call([
            BookSeeder::class,
            BorrowSeeder::class,
            AttendanceSeeder::class,
        ]);
    }
}
