<?php

namespace Tests\Feature;

use App\Filament\Resources\Borrows\Pages\CreateBorrow;
use App\Filament\Resources\Borrows\Pages\EditBorrow;
use App\Filament\Resources\Borrows\Pages\ListBorrows;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BorrowResourceTest extends TestCase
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
        Borrow::factory()->count(3)->create();

        Livewire::test(ListBorrows::class)
            ->assertOk();
    }

    public function test_list_page_displays_borrows(): void
    {
        $borrows = Borrow::factory()->count(3)->create();

        Livewire::test(ListBorrows::class)
            ->assertCanSeeTableRecords($borrows);
    }

    public function test_create_page_can_be_rendered(): void
    {
        Livewire::test(CreateBorrow::class)
            ->assertOk();
    }

    public function test_can_create_borrow(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['available_copies' => 5]);

        Livewire::test(CreateBorrow::class)
            ->fillForm([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'due_date' => now()->addDays(14)->format('Y-m-d'),
            ])
            ->call('create')
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(Borrow::class, [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'borrowed',
        ]);

        $book->refresh();
        $this->assertSame(4, $book->available_copies);
    }

    public function test_create_validates_required_fields(): void
    {
        Livewire::test(CreateBorrow::class)
            ->fillForm([
                'user_id' => null,
                'book_id' => null,
                'due_date' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'user_id' => 'required',
                'book_id' => 'required',
                'due_date' => 'required',
            ])
            ->assertNoRedirect();
    }

    public function test_edit_page_can_be_rendered(): void
    {
        $borrow = Borrow::factory()->create();

        Livewire::test(EditBorrow::class, ['record' => $borrow->getRouteKey()])
            ->assertOk();
    }

    public function test_can_edit_borrow(): void
    {
        $borrow = Borrow::factory()->create();

        Livewire::test(EditBorrow::class, ['record' => $borrow->getRouteKey()])
            ->fillForm([
                'notes' => 'Updated notes',
                'status' => 'overdue',
            ])
            ->call('save')
            ->assertNotified();

        $borrow->refresh();
        $this->assertSame('Updated notes', $borrow->notes);
        $this->assertSame('overdue', $borrow->status);
    }

    public function test_list_page_can_search_by_user_name(): void
    {
        $targetUser = User::factory()->create(['name' => 'Unique Borrower Name']);
        $targetBorrow = Borrow::factory()->create(['user_id' => $targetUser->id]);
        Borrow::factory()->count(3)->create();

        Livewire::test(ListBorrows::class)
            ->searchTable('Unique Borrower Name')
            ->assertCanSeeTableRecords([$targetBorrow]);
    }

    public function test_list_page_can_filter_by_status(): void
    {
        $borrowed = Borrow::factory()->create(['status' => 'borrowed']);
        $returned = Borrow::factory()->returned()->create();

        Livewire::test(ListBorrows::class)
            ->filterTable('status', 'borrowed')
            ->assertCanSeeTableRecords([$borrowed])
            ->assertCanNotSeeTableRecords([$returned]);
    }

    public function test_admin_can_return_book(): void
    {
        $book = Book::factory()->create(['available_copies' => 2]);
        $borrow = Borrow::factory()->create([
            'book_id' => $book->id,
            'status' => 'borrowed',
        ]);

        Livewire::test(ListBorrows::class)
            ->callTableAction('return', $borrow)
            ->assertNotified();

        $borrow->refresh();
        $this->assertSame('returned', $borrow->status);
        $this->assertNotNull($borrow->returned_at);

        $book->refresh();
        $this->assertSame(3, $book->available_copies);
    }

    public function test_return_action_hidden_for_returned_borrows(): void
    {
        $borrow = Borrow::factory()->returned()->create();

        Livewire::test(ListBorrows::class)
            ->assertTableActionHidden('return', $borrow);
    }

    public function test_return_action_visible_for_borrowed_borrows(): void
    {
        $borrow = Borrow::factory()->create(['status' => 'borrowed']);

        Livewire::test(ListBorrows::class)
            ->assertTableActionVisible('return', $borrow);
    }
}
