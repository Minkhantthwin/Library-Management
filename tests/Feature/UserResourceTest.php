<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserResourceTest extends TestCase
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
        User::factory()->count(3)->create();

        Livewire::test(ListUsers::class)
            ->assertOk();
    }

    public function test_create_page_can_be_rendered(): void
    {
        Livewire::test(CreateUser::class)
            ->assertOk();
    }

    public function test_can_create_user(): void
    {
        $newUser = User::factory()->make();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => $newUser->name,
                'email' => $newUser->email,
                'password' => 'password',
                'role' => 'user',
                'student_id' => $newUser->student_id,
                'phone' => $newUser->phone,
            ])
            ->call('create')
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(User::class, [
            'name' => $newUser->name,
            'email' => $newUser->email,
            'role' => 'user',
            'student_id' => $newUser->student_id,
        ]);
    }

    public function test_can_create_admin_user(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'New Admin',
                'email' => 'newadmin@library.wytu.edu',
                'password' => 'password',
                'role' => 'admin',
            ])
            ->call('create')
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas(User::class, [
            'email' => 'newadmin@library.wytu.edu',
            'role' => 'admin',
        ]);
    }

    public function test_create_validates_required_fields(): void
    {
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => null,
                'email' => null,
                'password' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'name' => 'required',
                'email' => 'required',
                'password' => 'required',
            ])
            ->assertNoRedirect();
    }

    public function test_create_validates_unique_email(): void
    {
        $existing = User::factory()->create();

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Test',
                'email' => $existing->email,
                'password' => 'password',
                'role' => 'user',
            ])
            ->call('create')
            ->assertHasFormErrors(['email' => 'unique'])
            ->assertNoRedirect();
    }

    public function test_edit_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->assertOk();
    }

    public function test_can_edit_user(): void
    {
        $user = User::factory()->create();

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm([
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
            ])
            ->call('save')
            ->assertNotified();

        $user->refresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated@example.com', $user->email);
    }

    public function test_edit_password_is_optional(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm([
                'name' => 'Same User',
                'password' => null,
            ])
            ->call('save')
            ->assertNotified();

        $user->refresh();
        $this->assertSame($originalPassword, $user->password);
    }

    public function test_list_page_displays_users(): void
    {
        $users = User::factory()->count(3)->create();

        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords($users);
    }

    public function test_list_page_can_search_by_name(): void
    {
        $targetUser = User::factory()->create(['name' => 'Unique Search Name']);
        User::factory()->count(3)->create();

        Livewire::test(ListUsers::class)
            ->searchTable('Unique Search Name')
            ->assertCanSeeTableRecords([$targetUser])
            ->assertCanNotSeeTableRecords(User::where('id', '!=', $targetUser->id)->where('id', '!=', $this->admin->id)->get());
    }

    public function test_list_page_can_filter_by_role(): void
    {
        $regularUsers = User::factory()->count(2)->create(['role' => 'user']);
        $adminUsers = User::factory()->count(2)->admin()->create();

        Livewire::test(ListUsers::class)
            ->filterTable('role', 'admin')
            ->assertCanSeeTableRecords($adminUsers->push($this->admin))
            ->assertCanNotSeeTableRecords($regularUsers);
    }
}
