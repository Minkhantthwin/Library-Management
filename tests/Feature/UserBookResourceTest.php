<?php

namespace Tests\Feature;

use App\Filament\User\Resources\Books\Pages\ManageBooks;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserBookResourceTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_list_page_can_be_rendered(): void
    {
        Book::factory()->count(3)->create();

        Livewire::test(ManageBooks::class)
            ->assertOk();
    }

    public function test_list_page_displays_books(): void
    {
        $books = Book::factory()->count(3)->create();

        Livewire::test(ManageBooks::class)
            ->assertCanSeeTableRecords($books);
    }

    public function test_can_search_by_title(): void
    {
        $target = Book::factory()->create(['title' => 'Unique Searchable Title']);
        Book::factory()->count(3)->create();

        Livewire::test(ManageBooks::class)
            ->searchTable('Unique Searchable Title')
            ->assertCanSeeTableRecords([$target]);
    }

    public function test_can_filter_by_category(): void
    {
        $category = Category::factory()->create();
        $categoryBooks = Book::factory()->count(2)->create(['category_id' => $category->id]);
        $otherBooks = Book::factory()->count(2)->create();

        Livewire::test(ManageBooks::class)
            ->filterTable('category_id', $category->id)
            ->assertCanSeeTableRecords($categoryBooks)
            ->assertCanNotSeeTableRecords($otherBooks);
    }

    public function test_can_filter_by_author(): void
    {
        $author = Author::factory()->create();
        $authorBooks = Book::factory()->count(2)->create(['author_id' => $author->id]);
        $otherBooks = Book::factory()->count(2)->create();

        Livewire::test(ManageBooks::class)
            ->filterTable('author_id', $author->id)
            ->assertCanSeeTableRecords($authorBooks)
            ->assertCanNotSeeTableRecords($otherBooks);
    }

    public function test_shows_availability(): void
    {
        $book = Book::factory()->create([
            'available_copies' => 3,
            'total_copies' => 5,
        ]);

        Livewire::test(ManageBooks::class)
            ->assertCanSeeTableRecords([$book]);
    }
}
