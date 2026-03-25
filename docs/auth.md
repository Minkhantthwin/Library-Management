# Authentication Setup

## Color Palette

| Name | Hex | Usage |
|------|-----|-------|
| Black Forest | `#194212` | Primary / sidebar / header backgrounds |
| Pale Slate | `#D1C9D1` | Page backgrounds / light surfaces / borders |
| Pitch Black | `#161511` | Text / dark accents |
| Red Ochre | `#D33F05` | Buttons / links / action highlights / errors |

---

## Filament Panel Configuration

Both panels use Filament's built-in login. The **admin panel** has no public registration. The **user panel** has login + registration.

### Admin Panel (`LibraryAdminPanelProvider`)

```php
return $panel
    ->id('library-admin')
    ->path('library-admin')
    ->login()
    // No ->registration() — admins are seeded only
    ->colors([
        'primary' => Color::hex('#D33F05'),  // Red Ochre
        'gray' => Color::hex('#194212'),     // Black Forest
    ]);
```

### User Panel (`UserPanelProvider`)

Create via: `php artisan make:filament-panel user --no-interaction`

```php
return $panel
    ->id('user')
    ->path('dashboard')
    ->login()
    ->registration()
    ->colors([
        'primary' => Color::hex('#D33F05'),  // Red Ochre
        'gray' => Color::hex('#194212'),     // Black Forest
    ]);
```

---

## User Model (`app/Models/User.php`)

Implement `FilamentUser` to control panel access by role:

```php
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    protected $fillable = [
        'name', 'email', 'password', 'role', 'student_id', 'phone',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'library-admin' => $this->role === 'admin',
            'user' => $this->role === 'user',
            default => false,
        };
    }
}
```

---

## Migration: Add Role to Users

`php artisan make:migration add_role_to_users_table --table=users --no-interaction`

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['user', 'admin'])->default('user')->after('password');
        $table->string('student_id', 50)->nullable()->unique()->after('role');
        $table->string('phone', 20)->nullable()->after('student_id');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'student_id', 'phone']);
    });
}
```

---

## Admin Seeder

`php artisan make:seeder AdminSeeder --no-interaction`

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@library.wytu.edu'],
            [
                'name' => 'Library Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
```

Register in `DatabaseSeeder.php`:

```php
public function run(): void
{
    $this->call([
        AdminSeeder::class,
    ]);
}
```

Run: `php artisan db:seed --class=AdminSeeder`

---

## Custom Login Page Theme

Override Filament's default auth page colors using a custom CSS theme.

### 1. Create CSS (`resources/css/filament/library-admin/theme.css`)

```css
:root {
    --black-forest: #194212;
    --pale-slate: #D1C9D1;
    --pitch-black: #161511;
    --red-ochre: #D33F05;
}

/* Auth page backgrounds */
.fi-simple-layout {
    background-color: var(--pale-slate) !important;
}

/* Auth card */
.fi-simple-main-ctn {
    background-color: #ffffff;
    border: 1px solid var(--pale-slate);
    border-radius: 0.75rem;
    box-shadow: 0 4px 24px rgba(22, 21, 17, 0.08);
}

/* Primary buttons */
.fi-btn-primary {
    background-color: var(--red-ochre) !important;
    border-color: var(--red-ochre) !important;
}

.fi-btn-primary:hover {
    background-color: #b83504 !important;
    border-color: #b83504 !important;
}

/* Links */
.fi-link {
    color: var(--red-ochre) !important;
}

/* Sidebar */
.fi-sidebar {
    background-color: var(--black-forest) !important;
}

/* Top bar */
.fi-topbar {
    background-color: var(--pitch-black) !important;
}
```

### 2. Register the Theme in Panel Provider

```php
use Filament\Support\Assets\Css;

->viteTheme('resources/css/filament/library-admin/theme.css')
```

---

## Frontend Login & Signup Pages (Custom Blade Override — Optional)

If you want fully custom login/signup pages beyond Filament's defaults:

### Custom Login Page

`php artisan make:filament-page Login --panel=user --type=custom --no-interaction`

Or override the view by publishing Filament views:

```bash
php artisan vendor:publish --tag=filament-panels-views
```

Then edit `resources/views/vendor/filament-panels/pages/auth/login.blade.php`:

```blade
<x-filament-panels::page.simple>
    <div class="min-h-screen flex items-center justify-center" style="background-color: #D1C9D1;">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold" style="color: #161511;">
                    WYTU Library
                </h1>
                <p class="text-sm mt-1" style="color: #194212;">
                    Sign in to your account
                </p>
            </div>

            {{ \Filament\Support\Facades\FilamentView::renderHook('panels::auth.login.form.before') }}

            <x-filament-panels::form wire:submit="authenticate">
                {{ $this->form }}

                <x-filament-panels::form.actions
                    :actions="$this->getCachedFormActions()"
                    :full-width="$this->hasFullWidthFormActions()"
                />
            </x-filament-panels::form>

            {{ \Filament\Support\Facades\FilamentView::renderHook('panels::auth.login.form.after') }}
        </div>
    </div>
</x-filament-panels::page.simple>
```

### Custom Registration Page

Same approach — publish views and edit `resources/views/vendor/filament-panels/pages/auth/register.blade.php` with the same color palette styling.

---

## Routes Summary

| Route | Panel | Auth Required | Description |
|-------|-------|---------------|-------------|
| `/library-admin/login` | Admin | No | Admin login |
| `/library-admin` | Admin | Yes (admin role) | Admin dashboard |
| `/dashboard/login` | User | No | User login |
| `/dashboard/register` | User | No | User registration |
| `/dashboard` | User | Yes (user role) | User dashboard |

---

## Artisan Commands Summary

```bash
# Create user panel
php artisan make:filament-panel user --no-interaction

# Migration
php artisan make:migration add_role_to_users_table --table=users --no-interaction
php artisan migrate

# Seeder
php artisan make:seeder AdminSeeder --no-interaction
php artisan db:seed --class=AdminSeeder

# Build frontend assets
npm run build
```
