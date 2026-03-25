<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Fiction', 'Non-Fiction', 'Science', 'Technology', 'History', 'Philosophy', 'Mathematics', 'Literature'];

        foreach ($categories as $name) {
            Category::factory()->create(['name' => $name]);
        }
    }
}
