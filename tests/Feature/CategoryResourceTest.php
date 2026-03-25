<?php

namespace Tests\Feature;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryResourceTest extends TestCase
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
        Category::factory()->count(3)->create();

        Livewire::test(ListCategories::class)
            ->assertOk();
    }

    public function test_list_page_displays_categories(): void
    {
        $categories = Category::factory()->count(3)->create();

        Livewire::test(ListCategories::class)
            ->assertCanSeeTableRecords($categories);
    }

    public function test_create_page_can_be_rendered(): void
    {
        Livewire::test(CreateCategory::class)
            ->assertOk();
    }

    public function test_can_create_category(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Science Fiction',
                'description' => 'Books about the future.',
            ])
            ->call('create')
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Category::class, [
            'name' => 'Science Fiction',
        ]);
    }

    public function test_create_validates_required_name(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required'])
            ->assertNoRedirect();
    }

    public function test_create_validates_unique_name(): void
    {
        Category::factory()->create(['name' => 'Fiction']);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Fiction',
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'unique'])
            ->assertNoRedirect();
    }

    public function test_edit_page_can_be_rendered(): void
    {
        $category = Category::factory()->create();

        Livewire::test(EditCategory::class, ['record' => $category->getRouteKey()])
            ->assertOk();
    }

    public function test_can_edit_category(): void
    {
        $category = Category::factory()->create();

        Livewire::test(EditCategory::class, ['record' => $category->getRouteKey()])
            ->fillForm([
                'name' => 'Updated Category',
                'description' => 'Updated description.',
            ])
            ->call('save')
            ->assertNotified();

        $category->refresh();
        $this->assertSame('Updated Category', $category->name);
        $this->assertSame('Updated description.', $category->description);
    }

    public function test_list_page_can_search_by_name(): void
    {
        $target = Category::factory()->create(['name' => 'Unique Category Name']);
        Category::factory()->count(3)->create();

        Livewire::test(ListCategories::class)
            ->searchTable('Unique Category Name')
            ->assertCanSeeTableRecords([$target]);
    }
}
