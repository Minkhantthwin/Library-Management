# University Library Management System — Database Schema

## Tables

### users

| Column | Type | Constraints |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL |
| email | VARCHAR(255) | NOT NULL, UNIQUE |
| email_verified_at | TIMESTAMP | NULLABLE |
| password | VARCHAR(255) | NOT NULL |
| role | ENUM('user', 'admin') | NOT NULL, DEFAULT 'user' |
| student_id | VARCHAR(50) | NULLABLE, UNIQUE |
| phone | VARCHAR(20) | NULLABLE |
| remember_token | VARCHAR(100) | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

---

### authors

| Column | Type | Constraints |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL |
| bio | TEXT | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

---

### categories

| Column | Type | Constraints |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL, UNIQUE |
| description | TEXT | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

---

### books

| Column | Type | Constraints |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| title | VARCHAR(255) | NOT NULL |
| isbn | VARCHAR(13) | NOT NULL, UNIQUE |
| description | TEXT | NULLABLE |
| author_id | BIGINT UNSIGNED | NOT NULL, FK → authors.id |
| category_id | BIGINT UNSIGNED | NOT NULL, FK → categories.id |
| publisher | VARCHAR(255) | NULLABLE |
| published_year | YEAR | NULLABLE |
| total_copies | INT UNSIGNED | NOT NULL, DEFAULT 1 |
| available_copies | INT UNSIGNED | NOT NULL, DEFAULT 1 |
| cover_image | VARCHAR(255) | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

**Indexes:** `author_id`, `category_id`

---

### borrows

| Column | Type | Constraints |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| user_id | BIGINT UNSIGNED | NOT NULL, FK → users.id |
| book_id | BIGINT UNSIGNED | NOT NULL, FK → books.id |
| borrowed_at | TIMESTAMP | NOT NULL |
| due_date | DATE | NOT NULL |
| returned_at | TIMESTAMP | NULLABLE |
| status | ENUM('borrowed', 'returned', 'overdue') | NOT NULL, DEFAULT 'borrowed' |
| notes | TEXT | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

**Indexes:** `user_id`, `book_id`, `status`

---

### attendances

| Column | Type | Constraints |
|--------|------|-------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT |
| user_id | BIGINT UNSIGNED | NOT NULL, FK → users.id |
| clock_in | TIMESTAMP | NOT NULL |
| clock_out | TIMESTAMP | NULLABLE |
| created_at | TIMESTAMP | NULLABLE |
| updated_at | TIMESTAMP | NULLABLE |

**Indexes:** `user_id`, `clock_in`

---

## Relationships

| Relationship | Description |
|---|---|
| users → borrows | One-to-Many (a user can borrow many books) |
| users → attendances | One-to-Many (a user has many clock-in/out records) |
| books → borrows | One-to-Many (a book can be borrowed many times) |
| books → authors | Many-to-One (a book belongs to one author) |
| books → categories | Many-to-One (a book belongs to one category) |

## ER Diagram

```
users 1──∞ borrows ∞──1 books
  │                       │
  │                       ├──1 authors
  │                       └──1 categories
  │
  └──1──∞ attendances
```
