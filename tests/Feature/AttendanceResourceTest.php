<?php

namespace Tests\Feature;

use App\Filament\Resources\Attendances\Pages\ManageAttendances;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AttendanceResourceTest extends TestCase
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
        Attendance::factory()->count(3)->create();

        Livewire::test(ManageAttendances::class)
            ->assertOk();
    }

    public function test_list_page_displays_attendance_records(): void
    {
        $attendances = Attendance::factory()->count(3)->create();

        Livewire::test(ManageAttendances::class)
            ->assertCanSeeTableRecords($attendances);
    }

    public function test_can_search_by_user_name(): void
    {
        $targetUser = User::factory()->create(['name' => 'Unique Attendance User']);
        $targetAttendance = Attendance::factory()->create(['user_id' => $targetUser->id]);
        Attendance::factory()->count(3)->create();

        Livewire::test(ManageAttendances::class)
            ->searchTable('Unique Attendance User')
            ->assertCanSeeTableRecords([$targetAttendance]);
    }

    public function test_can_filter_by_clocked_in_status(): void
    {
        $clockedIn = Attendance::factory()->create(['clock_out' => null]);
        $clockedOut = Attendance::factory()->create(['clock_out' => now()]);

        Livewire::test(ManageAttendances::class)
            ->filterTable('status', 'clocked_in')
            ->assertCanSeeTableRecords([$clockedIn])
            ->assertCanNotSeeTableRecords([$clockedOut]);
    }

    public function test_can_filter_by_clocked_out_status(): void
    {
        $clockedIn = Attendance::factory()->create(['clock_out' => null]);
        $clockedOut = Attendance::factory()->create(['clock_out' => now()]);

        Livewire::test(ManageAttendances::class)
            ->filterTable('status', 'clocked_out')
            ->assertCanSeeTableRecords([$clockedOut])
            ->assertCanNotSeeTableRecords([$clockedIn]);
    }

    public function test_admin_can_clock_in_user(): void
    {
        $user = User::factory()->create();

        Livewire::test(ManageAttendances::class)
            ->callAction('clock_in', data: [
                'user_id' => $user->id,
            ])
            ->assertNotified();

        $this->assertDatabaseHas(Attendance::class, [
            'user_id' => $user->id,
            'clock_out' => null,
        ]);
    }

    public function test_clock_in_requires_user_selection(): void
    {
        Livewire::test(ManageAttendances::class)
            ->callAction('clock_in', data: [
                'user_id' => null,
            ])
            ->assertHasActionErrors(['user_id' => 'required']);
    }

    public function test_admin_can_clock_out_user(): void
    {
        $attendance = Attendance::factory()->create(['clock_out' => null]);

        Livewire::test(ManageAttendances::class)
            ->callTableAction('clock_out', $attendance);

        $attendance->refresh();
        $this->assertNotNull($attendance->clock_out);
    }

    public function test_clock_out_action_hidden_for_already_clocked_out(): void
    {
        $attendance = Attendance::factory()->create(['clock_out' => now()]);

        Livewire::test(ManageAttendances::class)
            ->assertTableActionHidden('clock_out', $attendance);
    }

    public function test_clock_out_action_visible_for_clocked_in(): void
    {
        $attendance = Attendance::factory()->create(['clock_out' => null]);

        Livewire::test(ManageAttendances::class)
            ->assertTableActionVisible('clock_out', $attendance);
    }
}
