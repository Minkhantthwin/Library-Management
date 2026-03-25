# WYTU Library Management System

A university library management system built with Laravel 13 and Filament v5. Features two panels — an **Admin Panel** for full library operations and a **User Panel** (student portal) for browsing books, viewing borrows, and tracking attendance.

## Tech Stack

- **PHP** 8.3+ / **Laravel** 13.x
- **Filament** v5 (admin & user panels)
- **MySQL** 8.4 (via Laravel Sail)
- **Redis** Alpine (cache & sessions)
- **Tailwind CSS** v4 / **Vite** v8

## Requirements

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (for Laravel Sail)
- [Node.js](https://nodejs.org/) 20+ & npm

## Project Setup

### 1. Clone the repository

```bash
git clone <repository-url>
cd Library-Management
```

### 2. Install PHP dependencies

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs
```

### 3. Configure environment

```bash
cp .env.example .env
```

Update `.env` with the following for Sail:

```env
APP_NAME="WYTU Library"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=library_management
DB_USERNAME=sail
DB_PASSWORD=password

CACHE_STORE=redis
SESSION_DRIVER=redis

REDIS_HOST=redis
```

### 4. Start Sail containers

```bash
./vendor/bin/sail up -d
```

This starts three services:

| Service | Internal Port | Forwarded Port |
|---------|:---:|:---:|
| App | 80 | 80 |
| MySQL | 3306 | 3307 |
| Redis | 6379 | 6380 |

### 5. Generate application key

```bash
./vendor/bin/sail artisan key:generate
```

### 6. Run migrations

```bash
./vendor/bin/sail artisan migrate
```

### 7. Install frontend dependencies & build

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

## Database Seeding

Seed the database with sample data for development:

```bash
./vendor/bin/sail artisan db:seed
```

### What gets seeded

| Order | Seeder | Data Created |
|:---:|--------|-------------|
| 1 | `AdminSeeder` | 1 admin account |
| 2 | `AuthorSeeder` | 10 sample authors |
| 3 | `CategorySeeder` | 8 categories (Fiction, Non-Fiction, Science, Technology, History, Philosophy, Mathematics, Literature) |
| 4 | `UserFactory` | 10 student accounts |
| 5 | `BookSeeder` | 30 books (assigned to random authors & categories) |
| 6 | `BorrowSeeder` | 15 active + 25 returned + 5 overdue borrows |
| 7 | `AttendanceSeeder` | 50 attendance records |

### Default accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@library.wytu.edu` | `password` |
| Student | *(10 factory-generated)* | `password` |

### Re-seeding (fresh)

To drop all tables, re-run migrations, and re-seed:

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

## Running the Application

### With Sail (recommended)

```bash
# Start containers
./vendor/bin/sail up -d

# Vite dev server (for hot-reload during development)
./vendor/bin/sail npm run dev
```

### With Composer dev script

```bash
composer run dev
```

This starts the PHP server, queue worker, Pail log viewer, and Vite concurrently.

### Access the panels

| Panel | URL | Access |
|-------|-----|--------|
| Admin | [http://localhost/library-admin](http://localhost/library-admin) | Admin role only |
| User (Student) | [http://localhost/dashboard](http://localhost/dashboard) | User role (self-registration available) |

## Testing

```bash
# Run all tests
./vendor/bin/sail artisan test --compact

# Run a specific test file
./vendor/bin/sail artisan test --compact tests/Feature/ExampleTest.php

# Filter by test name
./vendor/bin/sail artisan test --compact --filter=testName
```

## Code Formatting

```bash
./vendor/bin/sail exec laravel.test ./vendor/bin/pint
```

## Project Structure

```
app/
├── Filament/
│   ├── Resources/          # Admin panel resources (Users, Books, Authors, Categories, Borrows, Attendances)
│   ├── User/
│   │   ├── Resources/      # User panel resources (Browse Books, Attendance Log)
│   │   └── Widgets/        # User dashboard widgets (8 total)
│   └── Widgets/            # Admin dashboard widgets (5 total)
├── Models/                 # Eloquent models (User, Book, Author, Category, Borrow, Attendance)
└── Providers/
    └── Filament/           # Panel providers (LibraryAdminPanelProvider, UserPanelProvider)
```

## License

Open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
