<?php

namespace Tests\Feature;

use App\Filament\User\Widgets\OverdueAlertBanner;
use App\Filament\User\Widgets\PopularBooksTable;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserDashboardWidgetTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_overdue_alert_banner_renders(): void
    {
        Livewire::test(OverdueAlertBanner::class)
            ->assertOk();
    }

    public function test_overdue_alert_shows_overdue_books(): void
    {
        $borrow = Borrow::factory()->overdue()->create(['user_id' => $this->user->id]);

        $component = Livewire::test(OverdueAlertBanner::class);

        $overdueBooks = $component->instance()->getOverdueBooks();
        $this->assertCount(1, $overdueBooks);
        $this->assertTrue($overdueBooks->first()->is($borrow));
    }

    public function test_overdue_alert_hidden_when_no_overdue(): void
    {
        Borrow::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'borrowed',
        ]);

        $component = Livewire::test(OverdueAlertBanner::class);
        $this->assertCount(0, $component->instance()->getOverdueBooks());
    }

    public function test_overdue_alert_can_be_dismissed(): void
    {
        Borrow::factory()->overdue()->create(['user_id' => $this->user->id]);

        $component = Livewire::test(OverdueAlertBanner::class);
        $this->assertFalse($component->instance()->isDismissed());

        $component->call('dismiss');
        $this->assertTrue($component->instance()->isDismissed());
    }

    public function test_popular_books_table_renders(): void
    {
        Livewire::test(PopularBooksTable::class)
            ->assertOk();
    }

    public function test_popular_books_shows_most_borrowed_this_month(): void
    {
        $popularBook = Book::factory()->create();
        Borrow::factory()->count(3)->create([
            'book_id' => $popularBook->id,
            'borrowed_at' => now(),
        ]);

        $lessPopularBook = Book::factory()->create();
        Borrow::factory()->create([
            'book_id' => $lessPopularBook->id,
            'borrowed_at' => now(),
        ]);

        Livewire::test(PopularBooksTable::class)
            ->assertCanSeeTableRecords([$popularBook, $lessPopularBook]);
    }
}
