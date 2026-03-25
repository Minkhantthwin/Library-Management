<?php

namespace Tests\Feature;

use App\Filament\Resources\Books\Pages\CreateBook;
use App\Filament\Resources\Books\Pages\EditBook;
use App\Filament\Resources\Books\Pages\ListBooks;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BookResourceTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    public function test_list_page_can_be_rendered(): void
    {
        Book::factory()->count(3)->create();

        Livewire::test(ListBooks::class)
            ->assertOk();
    }

    public function test_list_page_displays_books(): void
    {
        $books = Book::factory()->count(3)->create();

        Livewire::test(ListBooks::class)
            ->assertCanSeeTableRecords($books);
    }

    public function test_create_page_can_be_rendered(): void
    {
        Livewire::test(CreateBook::class)
            ->assertOk();
    }

    public function test_can_create_book(): void
    {
        $author = Author::factory()->create();
        $category = Category::factory()->create();
        $newBook = Book::factory()->make([
            'author_id' => $author->id,
            'category_id' => $category->id,
        ]);

        Livewire::test(CreateBook::class)
            ->fillForm([
                'title' => $newBook->title,
                'isbn' => $newBook->isbn,
                'author_id' => $author->id,
                'category_id' => $category->id,
                'total_copies' => $newBook->total_copies,
                'available_copies' => $newBook->available_copies,
            ])
            ->call('create')
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Book::class, [
            'title' => $newBook->title,
            'isbn' => $newBook->isbn,
            'author_id' => $author->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_create_validates_required_fields(): void
    {
        Livewire::test(CreateBook::class)
            ->fillForm([
                'title' => null,
                'isbn' => null,
                'author_id' => null,
                'category_id' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'title' => 'required',
                'isbn' => 'required',
                'author_id' => 'required',
                'category_id' => 'required',
            ])
            ->assertNoRedirect();
    }

    public function test_create_validates_unique_isbn(): void
    {
        $existing = Book::factory()->create();

        Livewire::test(CreateBook::class)
            ->fillForm([
                'title' => 'Some Title',
                'isbn' => $existing->isbn,
                'author_id' => $existing->author_id,
                'category_id' => $existing->category_id,
                'total_copies' => 1,
                'available_copies' => 1,
            ])
            ->call('create')
            ->assertHasFormErrors(['isbn' => 'unique'])
            ->assertNoRedirect();
    }

    public function test_edit_page_can_be_rendered(): void
    {
        $book = Book::factory()->create();

        Livewire::test(EditBook::class, ['record' => $book->getRouteKey()])
            ->assertOk();
    }

    public function test_can_edit_book(): void
    {
        $book = Book::factory()->create();

        Livewire::test(EditBook::class, ['record' => $book->getRouteKey()])
            ->fillForm([
                'title' => 'Updated Book Title',
                'total_copies' => 5,
                'available_copies' => 3,
            ])
            ->call('save')
            ->assertNotified();

        $book->refresh();
        $this->assertSame('Updated Book Title', $book->title);
        $this->assertSame(5, $book->total_copies);
        $this->assertSame(3, $book->available_copies);
    }

    public function test_list_page_can_search_by_title(): void
    {
        $target = Book::factory()->create(['title' => 'Unique Book Title']);
        Book::factory()->count(3)->create();

        Livewire::test(ListBooks::class)
            ->searchTable('Unique Book Title')
            ->assertCanSeeTableRecords([$target]);
    }

    public function test_list_page_can_filter_by_author(): void
    {
        $author = Author::factory()->create();
        $authorBooks = Book::factory()->count(2)->create(['author_id' => $author->id]);
        $otherBooks = Book::factory()->count(2)->create();

        Livewire::test(ListBooks::class)
            ->filterTable('author_id', $author->id)
            ->assertCanSeeTableRecords($authorBooks)
            ->assertCanNotSeeTableRecords($otherBooks);
    }

    public function test_list_page_can_filter_by_category(): void
    {
        $category = Category::factory()->create();
        $categoryBooks = Book::factory()->count(2)->create(['category_id' => $category->id]);
        $otherBooks = Book::factory()->count(2)->create();

        Livewire::test(ListBooks::class)
            ->filterTable('category_id', $category->id)
            ->assertCanSeeTableRecords($categoryBooks)
            ->assertCanNotSeeTableRecords($otherBooks);
    }
}
