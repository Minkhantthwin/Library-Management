# Application Flow

## System Overview

A university library management system with two Filament panels:

- **Admin Panel** (`/library-admin`) — Full library operations: manage books, authors, categories, users, borrows, and attendance.
- **User Panel** (`/dashboard`) — Student portal: browse books, view borrows, clock in/out, check attendance history.

---

## Authentication & Authorization

### Login Flow

```
User visits /library-admin or /dashboard
  │
  ├─ Not authenticated → redirected to panel login page
  │
  └─ Authenticated → User::canAccessPanel() checks role
       │
       ├─ role = 'admin'  → /library-admin ✓   /dashboard ✗
       └─ role = 'user'   → /library-admin ✗   /dashboard ✓
```

### User Registration

- Students can self-register at `/dashboard/register` (default role: `user`)
- Admins create users (with any role) via the admin panel's User Management resource

### Default Accounts (Seeded)

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@library.wytu.edu` | `password` |
| Users | 10 factory-generated students | `password` |

---

## Admin Panel — `/library-admin`

### Dashboard Widgets

```
┌─────────────────────────────────────────────────────┐
│  Stats Overview (sort: 1)                           │
│  Total Books │ Active Borrows │ Overdue │ Visitors  │
├─────────────────────────────────────────────────────┤
│  Borrow Trends Chart (sort: 2, full width)          │
│  Line chart — borrows vs returns, last 12 months    │
├──────────────────────────┬──────────────────────────┤
│  Popular Books (sort: 3) │ Category Breakdown       │
│  Top 5 most borrowed     │ (sort: 4) Doughnut chart │
├──────────────────────────┴──────────────────────────┤
│  Recent Activity (sort: 5, full width)              │
│  Latest 10 borrow/return actions                    │
└─────────────────────────────────────────────────────┘
```

### Resources

#### Users (`/library-admin/users`)

Full CRUD — create, list, edit, delete.

| Field | Type | Notes |
|-------|------|-------|
| name | Text | Required |
| email | Text | Required, unique |
| password | Password | Required on create, optional on edit |
| role | Select | `admin` or `user` |
| student_id | Text | Unique, nullable |
| phone | Text | Nullable |

---

#### Authors (`/library-admin/authors`)

Full CRUD.

| Field | Type | Notes |
|-------|------|-------|
| name | Text | Required |
| bio | Textarea | Nullable |

Table shows book count per author.

---

#### Categories (`/library-admin/categories`)

Full CRUD.

| Field | Type | Notes |
|-------|------|-------|
| name | Text | Required, unique |
| description | Textarea | Nullable |

Table shows book count per category.

---

#### Books (`/library-admin/books`)

Full CRUD.

| Field | Type | Notes |
|-------|------|-------|
| title | Text | Required |
| isbn | Text | Required, unique |
| author_id | Select | Relationship, searchable |
| category_id | Select | Relationship, searchable |
| publisher | Text | Nullable |
| published_year | Number | Nullable |
| total_copies | Number | Required |
| available_copies | Number | Required |
| description | Textarea | Nullable |

Filters: by author, by category.

---

#### Borrows (`/library-admin/borrows`)

CRUD + custom **Return** action.

| Field | Type | Notes |
|-------|------|-------|
| user_id | Select | Relationship, searchable, required |
| book_id | Select | Relationship, searchable, required |
| due_date | Date | Required, default: today + 14 days |
| status | Select | `borrowed` / `returned` / `overdue` — visible on edit only |
| notes | Textarea | Nullable |

Filters: by status, by user, by book.

##### Borrow Creation Flow

```
Admin fills form (user, book, due_date)
  │
  ├─ beforeCreate: sets borrowed_at = now(), status = 'borrowed'
  │
  └─ afterCreate: book.available_copies decremented by 1
```

##### Return Book Flow

```
Admin clicks "Return" action on a borrowed/overdue record
  │
  ├─ Confirmation modal: "Return '{title}' borrowed by {user}?"
  │
  └─ On confirm:
       ├─ borrow.returned_at = now()
       ├─ borrow.status = 'returned'
       ├─ book.available_copies incremented by 1
       └─ Success notification sent
```

---

#### Attendance (`/library-admin/attendances`)

Simple resource (single page, no standard create). Custom actions only.

| Column | Description |
|--------|-------------|
| User | Name + Student ID |
| Clock In | Timestamp |
| Clock Out | Timestamp or "Still in library" |
| Duration | Calculated badge (green if active, gray if completed) |

Filters: by user, by status (Currently In / Clocked Out).

##### Admin Clock-In Flow

```
Admin clicks "Clock In User" header action
  │
  ├─ Modal: select user (excludes users already clocked in)
  │
  └─ Creates Attendance record with clock_in = now()
```

##### Admin Clock-Out Flow

```
Admin clicks "Clock Out" row action (visible only for open records)
  │
  ├─ Confirmation modal with user name and clock-in time
  │
  └─ Updates attendance: clock_out = now()
```

---

## User Panel — `/dashboard`

### Dashboard Widgets

```
┌─────────────────────────────────────────────────────┐
│  ⚠ Overdue Alert Banner (sort: 0, full width)       │
│  Danger banner listing overdue books — dismissible   │
├─────────────────────────────────────────────────────┤
│  Welcome Banner (sort: 1, full width)                │
│  Greeting + Student ID + Clock In/Out button         │
├─────────────────────────────────────────────────────┤
│  Stats Overview (sort: 2)                            │
│  Books Borrowed │ Due Soon │ Library Visits           │
├─────────────────────────────────────────────────────┤
│  My Active Borrows (sort: 3, full width)             │
│  Table: book, borrowed date, due date, status        │
├─────────────────────────────────────────────────────┤
│  New Arrivals (sort: 4, full width)                  │
│  5 most recently added books with availability       │
├─────────────────────────────────────────────────────┤
│  Popular This Month (sort: 5, full width)            │
│  Top 5 most borrowed books this month                │
├──────────────────────────┬──────────────────────────┤
│  Recent Returns (sort: 6)│ Quick Actions (sort: 7)  │
│  Last 5 returned books   │ Browse Books link         │
│  (half on md+)           │ Attendance Log link       │
│                          │ (half on md+)             │
└──────────────────────────┴──────────────────────────┘
```

#### Overdue Alert Banner

- Shows when user has **overdue** borrows (status = `overdue`)
- Lists each overdue book title with "overdue by X days"
- Dismissible per day (session-based, reappears next day)
- Polls every 60 seconds

#### Welcome Banner

- Greeting with user name and current date
- Student ID display (if set)
- **Clock In** button — visible when no open attendance today
- **Clock Out** button — visible when clocked in, shows elapsed time
- Polls every 10 seconds

##### User Clock-In/Out Flow

```
User clicks "Clock In"
  │
  └─ Creates Attendance record: user_id + clock_in = now()

User clicks "Clock Out"
  │
  ├─ Finds today's open attendance (clock_out IS NULL)
  │
  └─ Updates: clock_out = now()
```

#### Stats Overview

| Card | Value | Color |
|------|-------|-------|
| Books Borrowed | Active borrows (status = `borrowed`) | Primary |
| Due Soon | Due within 3 days + overdue count | Red if overdue, amber if due soon, green otherwise |
| Library Visits | Attendance count this month | Info |

#### Active Borrows Table

- Shows user's `borrowed` and `overdue` records
- Sorted by due date ascending (most urgent first)
- Due date shows relative context ("Due in 2 days" / "Overdue by 3 days")
- Status badges: borrowed (primary), overdue (danger)

#### New Arrivals Table

- 5 most recently added books
- Shows title, author, category badge, availability ratio, "added X ago"

#### Popular This Month Table

- Top 5 books by borrow count this month (using `withCount` subquery)
- Shows title, author, borrow count badge, availability ratio

#### Recent Returns Table

- Last 5 returned borrows for the current user
- Half-width on desktop, full-width on mobile

#### Quick Actions

- **Browse Books** → `/dashboard/books`
- **Attendance Log** → `/dashboard/attendances`
- Half-width on desktop, full-width on mobile

---

### Resources

#### Browse Books (`/dashboard/books`)

**Read-only** — no create, edit, or delete.

| Column | Visible | Notes |
|--------|---------|-------|
| title | Always | Searchable, sortable |
| author | `sm+` | Searchable, sortable |
| category | `md+` | Badge, sortable |
| isbn | `lg+` | Toggleable, hidden by default |
| available | Always | Shows "X / Y", red if 0, green otherwise |
| publisher | `lg+` | Toggleable, hidden by default |
| published_year | `lg+` | Toggleable, hidden by default |

Filters: by category, by author.

---

#### Attendance Log (`/dashboard/attendances`)

**Read-only** — scoped to current user only.

| Column | Visible | Notes |
|--------|---------|-------|
| clock_in | Always | DateTime, sortable |
| clock_out | Always | DateTime or "Still in library" |
| duration | Always | Badge — green if active, gray if completed |
| date | `sm+` | Date format, sortable |

Default sort: `clock_in` descending.

---

## Core Data Flows

### Book Borrowing Lifecycle

```
                    Admin creates borrow
                           │
                           ▼
              ┌────────────────────────┐
              │   status: 'borrowed'   │
              │   borrowed_at: now()   │
              │   available_copies--   │
              └────────────────────────┘
                           │
              ┌────────────┴────────────┐
              ▼                         ▼
     Due date passes              Admin returns
     (status → 'overdue')              │
              │                        ▼
              │            ┌────────────────────────┐
              │            │   status: 'returned'   │
              └───────────▶│   returned_at: now()   │
                           │   available_copies++   │
                           └────────────────────────┘
```

**User visibility at each stage:**

| Stage | Overdue Alert | Stats | Active Borrows | Recent Returns |
|-------|:---:|:---:|:---:|:---:|
| Borrowed | — | Books Borrowed +1 | ✓ shown | — |
| Due Soon (≤3 days) | — | Due Soon +1 | ✓ shown | — |
| Overdue | ✓ listed | Due Soon +1 (red) | ✓ shown (danger) | — |
| Returned | — | — | — | ✓ shown |

### Attendance Lifecycle

```
     User "Clock In" (dashboard)          Admin "Clock In User"
              │                                    │
              ▼                                    ▼
     ┌────────────────────┐           ┌────────────────────┐
     │ clock_in: now()    │           │ clock_in: now()    │
     │ clock_out: null    │           │ clock_out: null    │
     └────────────────────┘           └────────────────────┘
              │                                    │
              ▼                                    ▼
     User "Clock Out"                 Admin "Clock Out" action
              │                                    │
              ▼                                    ▼
     ┌────────────────────┐           ┌────────────────────┐
     │ clock_out: now()   │           │ clock_out: now()   │
     └────────────────────┘           └────────────────────┘
```

---

## Permissions Matrix

| Feature | Admin Panel | User Panel |
|---------|:-----------:|:----------:|
| Manage Books (CRUD) | ✓ | Read-only browse |
| Manage Authors | ✓ | ✗ |
| Manage Categories | ✓ | ✗ |
| Manage Users | ✓ | ✗ |
| Create Borrows | ✓ | ✗ |
| Return Books | ✓ | ✗ |
| View Own Borrows | — | ✓ (widgets) |
| Clock In/Out Self | — | ✓ (welcome banner) |
| Clock In/Out Others | ✓ | ✗ |
| View All Attendance | ✓ | Own records only |
| Dashboard Analytics | ✓ (charts, stats) | ✓ (personal stats) |

---

## Mobile Responsiveness

The user panel is optimized for mobile use:

- **Welcome Banner**: Stacks vertically on small screens (`flex-col` → `sm:flex-row`)
- **Overdue Alert**: Book entries stack vertically on mobile
- **Table Widgets**: Less important columns hidden on small screens via `visibleFrom('sm'|'md'|'lg')`
- **Half-Width Widgets** (Recent Returns, Quick Actions): Full-width on mobile, half-width on `md+`
- **Browse Books**: Progressive column disclosure — title + availability always visible, author from `sm`, category from `md`, ISBN from `lg`

---

## Database Seeding Order

```
1. AdminSeeder        → Library Admin account
2. AuthorSeeder       → Sample authors
3. CategorySeeder     → Sample categories
4. User::factory(10)  → 10 student accounts
5. BookSeeder         → Books with author/category relationships
6. BorrowSeeder       → 15 borrowed + 25 returned + 5 overdue
7. AttendanceSeeder   → 50 attendance records
```