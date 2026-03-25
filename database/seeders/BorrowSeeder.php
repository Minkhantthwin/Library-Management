<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Database\Seeder;

class BorrowSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $books = Book::all();

        // Active borrows
        Borrow::factory(15)
            ->recycle($users)
            ->recycle($books)
            ->create();

        // Returned borrows
        Borrow::factory(25)
            ->returned()
            ->recycle($users)
            ->recycle($books)
            ->create();

        // Overdue borrows
        Borrow::factory(5)
            ->overdue()
            ->recycle($users)
            ->recycle($books)
            ->create();
    }
}
