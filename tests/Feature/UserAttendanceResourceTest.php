<?php

namespace Tests\Feature;

use App\Filament\User\Resources\Attendances\Pages\ManageAttendances;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserAttendanceResourceTest extends TestCase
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
        Attendance::factory()->count(3)->create(['user_id' => $this->user->id]);

        Livewire::test(ManageAttendances::class)
            ->assertOk();
    }

    public function test_only_shows_own_attendance(): void
    {
        $ownAttendances = Attendance::factory()->count(2)->create(['user_id' => $this->user->id]);
        $otherAttendances = Attendance::factory()->count(2)->create();

        Livewire::test(ManageAttendances::class)
            ->assertCanSeeTableRecords($ownAttendances)
            ->assertCanNotSeeTableRecords($otherAttendances);
    }

    public function test_shows_clock_in_and_clock_out(): void
    {
        $attendance = Attendance::factory()->create([
            'user_id' => $this->user->id,
            'clock_in' => now()->subHours(2),
            'clock_out' => now()->subHour(),
        ]);

        Livewire::test(ManageAttendances::class)
            ->assertCanSeeTableRecords([$attendance]);
    }

    public function test_shows_open_attendance_without_clock_out(): void
    {
        $attendance = Attendance::factory()->create([
            'user_id' => $this->user->id,
            'clock_out' => null,
        ]);

        Livewire::test(ManageAttendances::class)
            ->assertCanSeeTableRecords([$attendance]);
    }
}
