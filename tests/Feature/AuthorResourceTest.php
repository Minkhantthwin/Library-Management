<?php

namespace Tests\Feature;

use App\Filament\Resources\Authors\Pages\CreateAuthor;
use App\Filament\Resources\Authors\Pages\EditAuthor;
use App\Filament\Resources\Authors\Pages\ListAuthors;
use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthorResourceTest extends TestCase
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
        Author::factory()->count(3)->create();

        Livewire::test(ListAuthors::class)
            ->assertOk();
    }

    public function test_list_page_displays_authors(): void
    {
        $authors = Author::factory()->count(3)->create();

        Livewire::test(ListAuthors::class)
            ->assertCanSeeTableRecords($authors);
    }

    public function test_create_page_can_be_rendered(): void
    {
        Livewire::test(CreateAuthor::class)
            ->assertOk();
    }

    public function test_can_create_author(): void
    {
        $newAuthor = Author::factory()->make();

        Livewire::test(CreateAuthor::class)
            ->fillForm([
                'name' => $newAuthor->name,
                'bio' => $newAuthor->bio,
            ])
            ->call('create')
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Author::class, [
            'name' => $newAuthor->name,
        ]);
    }

    public function test_create_validates_required_name(): void
    {
        Livewire::test(CreateAuthor::class)
            ->fillForm([
                'name' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required'])
            ->assertNoRedirect();
    }

    public function test_edit_page_can_be_rendered(): void
    {
        $author = Author::factory()->create();

        Livewire::test(EditAuthor::class, ['record' => $author->getRouteKey()])
            ->assertOk();
    }

    public function test_can_edit_author(): void
    {
        $author = Author::factory()->create();

        Livewire::test(EditAuthor::class, ['record' => $author->getRouteKey()])
            ->fillForm([
                'name' => 'Updated Author Name',
                'bio' => 'Updated bio text.',
            ])
            ->call('save')
            ->assertNotified();

        $author->refresh();
        $this->assertSame('Updated Author Name', $author->name);
        $this->assertSame('Updated bio text.', $author->bio);
    }

    public function test_list_page_can_search_by_name(): void
    {
        $target = Author::factory()->create(['name' => 'Unique Author Name']);
        Author::factory()->count(3)->create();

        Livewire::test(ListAuthors::class)
            ->searchTable('Unique Author Name')
            ->assertCanSeeTableRecords([$target]);
    }
}
