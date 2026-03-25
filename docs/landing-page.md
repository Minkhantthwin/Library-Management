# Dashboard Landing Pages

## Admin Dashboard (`/library-admin`)

### Overview

The admin dashboard is the operational hub — focused on library statistics, borrowing analytics, and system health at a glance.

### Layout

```
┌─────────────────────────────────────────────────────┐
│  Stat Cards (4 across)                              │
│  ┌──────┐ ┌──────┐ ┌──────────┐ ┌────────────────┐ │
│  │Total │ │Active│ │ Overdue  │ │ Today's        │ │
│  │Books │ │Borrows│ │ Returns │ │ Visitors       │ │
│  └──────┘ └──────┘ └──────────┘ └────────────────┘ │
├─────────────────────────────────────────────────────┤
│  Borrow Trends (Line/Bar Chart)                     │
│  ┌─────────────────────────────────────────────────┐│
│  │  Monthly borrows vs returns — last 12 months    ││
│  └─────────────────────────────────────────────────┘│
├──────────────────────────┬──────────────────────────┤
│  Popular Books (Table)   │  Category Breakdown      │
│  ┌──────────────────────┐│  ┌──────────────────────┐│
│  │  Top 5 most borrowed ││  │  Pie/Donut chart     ││
│  │  books this month    ││  │  borrows by category ││
│  └──────────────────────┘│  └──────────────────────┘│
├──────────────────────────┴──────────────────────────┤
│  Recent Activity (Table)                            │
│  ┌─────────────────────────────────────────────────┐│
│  │  Latest 10 borrow/return actions                ││
│  └─────────────────────────────────────────────────┘│
└─────────────────────────────────────────────────────┘
```

### Widgets

#### 1. Stat Cards (StatsOverviewWidget)

| Card | Value | Description | Icon |
|------|-------|-------------|------|
| Total Books | `books.count()` | Total books in the library | `heroicon-o-book-open` |
| Active Borrows | `borrows.where(status, borrowed).count()` | Currently checked-out books | `heroicon-o-arrow-up-tray` |
| Overdue Returns | `borrows.where(status, overdue).count()` | Past due date, not returned | `heroicon-o-exclamation-triangle` |
| Today's Visitors | `attendances.whereDate(clock_in, today).count()` | Students clocked in today | `heroicon-o-user-group` |

Each card shows:
- Current value
- Trend indicator vs previous period (↑ 12% or ↓ 5%)
- Color: green (good), red (overdue), blue (neutral)

#### 2. Borrow Trends Chart (ChartWidget)

- **Type:** Line chart (dual series)
- **Series 1:** Borrows per month (primary color `#b83504`)
- **Series 2:** Returns per month (gray)
- **Period:** Last 12 months
- **Data source:** `borrows` table grouped by month on `borrowed_at` and `returned_at`

#### 3. Popular Books Table (TableWidget)

| # | Title | Author | Times Borrowed | Available |
|---|-------|--------|----------------|-----------|
| 1 | ... | ... | 23 | 2/5 |
| 2 | ... | ... | 18 | 0/3 |

- Top 5 most borrowed books in current month
- Links to the book resource page
- Shows availability ratio (`available_copies / total_copies`)

#### 4. Category Breakdown Chart (ChartWidget)

- **Type:** Doughnut chart
- **Data:** Count of active borrows grouped by `categories.name`
- **Colors:** Auto-assigned from Filament palette

#### 5. Recent Activity Table (TableWidget)

| Time | Student | Book | Action |
|------|---------|------|--------|
| 2 min ago | John Doe | Clean Code | Borrowed |
| 15 min ago | Jane Smith | Design Patterns | Returned |

- Latest 10 borrow/return records
- Relative timestamps
- Action badge: `Borrowed` (primary), `Returned` (success), `Overdue` (danger)

### Filament Implementation

```php
// Admin dashboard widgets, registered in LibraryAdminPanelProvider
// or auto-discovered from app/Filament/Widgets/

StatsOverview::class,          // 4 stat cards — full width
BorrowTrendsChart::class,      // line chart — full width
PopularBooksTable::class,      // table — half width (left)
CategoryBreakdownChart::class, // doughnut — half width (right)
RecentActivityTable::class,    // table — full width
```

Widget column spans:
```php
protected int | string | array $columnSpan = 'full'; // or 1 for half
```

---

## User Dashboard (`/dashboard`)

### Overview

The user dashboard is the student's personal library portal — quick access to borrowing, searching books, checking due dates, and clocking in/out.

### Layout

```
┌─────────────────────────────────────────────────────┐
│  Welcome Banner                                     │
│  ┌─────────────────────────────────────────────────┐│
│  │  "Welcome back, {name}!"                        ││
│  │  Student ID: STU-XXXX  |  Clock In / Clock Out  ││
│  └─────────────────────────────────────────────────┘│
├─────────────────────────────────────────────────────┤
│  Stat Cards (3 across)                              │
│  ┌──────────┐ ┌──────────────┐ ┌──────────────────┐│
│  │ Books    │ │  Due Soon    │ │ Library Visits   ││
│  │ Borrowed │ │  (≤ 3 days)  │ │ This Month       ││
│  └──────────┘ └──────────────┘ └──────────────────┘│
├─────────────────────────────────────────────────────┤
│  My Active Borrows (Table)                          │
│  ┌─────────────────────────────────────────────────┐│
│  │  Book Title | Borrowed On | Due Date | Status   ││
│  │  (only active/overdue — not returned)           ││
│  └─────────────────────────────────────────────────┘│
├──────────────────────────┬──────────────────────────┤
│  My Borrow History       │  Quick Actions           │
│  ┌──────────────────────┐│  ┌──────────────────────┐│
│  │  Recent 5 returned   ││  │  🔍 Search Books     ││
│  │  books               ││  │  📋 View All Borrows ││
│  └──────────────────────┘│  │  🕐 Attendance Log   ││
│                          │  └──────────────────────┘│
└──────────────────────────┴──────────────────────────┘
```

### Widgets

#### 1. Welcome Banner (Custom Widget)

- Greeting with user's name
- Student ID display
- **Clock In / Clock Out** button:
  - If no open attendance today → show "Clock In" (primary button)
  - If clocked in but not out → show "Clock Out" (danger button) + duration
- Current date and time

#### 2. Stat Cards (StatsOverviewWidget)

| Card | Value | Description | Icon |
|------|-------|-------------|------|
| Books Borrowed | `auth.user.borrows.where(status, borrowed).count()` | Currently held books | `heroicon-o-book-open` |
| Due Soon | `auth.user.borrows.where(due_date, <=, now+3days).where(status, borrowed).count()` | Due within 3 days | `heroicon-o-clock` |
| Library Visits | `auth.user.attendances.whereMonth(clock_in, currentMonth).count()` | Visits this month | `heroicon-o-calendar-days` |

Color coding:
- Due Soon: turns **red** if any are overdue, **amber** if due within 1 day, **green** otherwise

#### 3. My Active Borrows Table (TableWidget)

| Book | Borrowed On | Due Date | Status |
|------|-------------|----------|--------|
| Clean Code | Mar 20 | Mar 27 | Borrowed |
| Design Patterns | Mar 15 | Mar 22 | **Overdue** |

- Filtered to `auth()->user()` + status `borrowed` or `overdue`
- Sorted by due date ascending (most urgent first)
- Due date shows relative context: "in 2 days", "overdue by 3 days"
- Status badges: `Borrowed` (primary), `Overdue` (danger with pulse)

#### 4. My Borrow History (TableWidget)

- Last 5 returned books for the current user
- Shows: title, borrowed date, returned date
- Half width (left column)

#### 5. Quick Actions (Custom Widget)

Simple card with action links:

| Action | Route | Icon |
|--------|-------|------|
| Search Books | Books resource (list) | `heroicon-o-magnifying-glass` |
| View All Borrows | Borrows resource (list) | `heroicon-o-clipboard-document-list` |
| Attendance Log | Attendances resource (list) | `heroicon-o-clock` |

Half width (right column)

### Filament Implementation

```php
// User dashboard widgets, registered in UserPanelProvider
// or auto-discovered from app/Filament/User/Widgets/

WelcomeBanner::class,          // custom — full width
UserStatsOverview::class,      // 3 stat cards — full width
ActiveBorrowsTable::class,     // table — full width
BorrowHistoryTable::class,     // table — half width (left)
QuickActions::class,           // custom card — half width (right)
```

---

## Shared Notes

### Data Queries

All dashboard queries should be optimized:
- Use `withCount()` and `selectRaw()` for aggregate stats
- Cache stats for 5 minutes using `Cache::remember()`
- Use `->lazy()` or pagination on tables to avoid loading full datasets

### Polling

- Stat widgets: poll every 30 seconds (`protected static ?string $pollingInterval = '30s'`)
- Tables: poll every 60 seconds
- Clock in/out button: poll every 10 seconds (to update duration timer)

### Responsive

- Stat cards: 1 column on mobile, 3-4 on desktop
- Tables: horizontally scrollable on mobile
- Charts: responsive with aspect ratio preservation