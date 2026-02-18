# Bookstore Monolithic — Vanilla PHP 8.2 + MySQL 8.0

## Context
Build an online bookstore from scratch using only vanilla PHP and MySQL, with zero framework dependencies.
The goal is a fully functional e-commerce site that runs entirely in Docker Compose — no local PHP/MySQL install needed.
Code duplication is eliminated through shared classes (autoloaded from `src/`) and shared HTML partials (`includes/`).

---

## Directory Structure

```
bookstore-monolithic/
├── docker-compose.yml
├── docker/
│   ├── php/
│   │   ├── Dockerfile
│   │   └── php.ini
│   ├── mysql/
│   │   └── init/
│   │       ├── 01-schema.sql     # Tables
│   │       └── 02-seed-books.sql # Preloaded books
│   └── seed.php                  # User seeder (runs at container start)
│
├── public/                   # Apache DocumentRoot (only this dir is web-accessible)
│   ├── index.php             # Homepage — paginated book list
│   ├── book.php              # Book detail
│   ├── cart.php              # Cart view + add/update/remove (PRG pattern)
│   ├── checkout.php          # Checkout form + POST saves order
│   ├── orders.php            # Customer's order history
│   ├── login.php
│   ├── register.php
│   ├── logout.php            # POST-only (prevents CSRF logout via GET)
│   ├── admin/
│   │   ├── index.php         # Dashboard (summary counts)
│   │   ├── books.php         # Book list with edit/delete
│   │   ├── book-form.php     # Create + edit book (same form, ?id= toggles mode)
│   │   ├── book-delete.php   # POST-only delete handler
│   │   ├── orders.php        # All orders + status update
│   │   ├── order-detail.php  # Single order detail
│   │   └── users.php         # All users (read-only)
│   └── assets/
│       ├── css/app.css
│       └── js/app.js
│
├── src/                      # Shared classes — never web-accessible
│   ├── Database.php          # PDO singleton
│   ├── Auth.php              # Session-based auth
│   ├── Book.php              # Book model (CRUD)
│   ├── Cart.php              # Session cart
│   ├── Order.php             # Order + order_items persistence
│   └── User.php              # User model
│
└── includes/                 # Shared partials — never web-accessible
    ├── bootstrap.php         # Required FIRST by every page
    ├── header.php            # <html>, <head>, <nav> with cart badge
    └── footer.php            # Closing tags
```

**Key rule:** `src/` and `includes/` live one level above `public/`, so Apache can never serve them directly.

---

## Docker Compose

### Services
| Service | Image | Port | Purpose |
|---|---|---|---|
| `app` | Custom (`php:8.2-apache`) | 8080 | PHP + Apache |
| `db` | `mysql:8.0` | — | MySQL (internal only) |
| `phpmyadmin` | `phpmyadmin:5` | 8081 | DB admin UI |

- `db` healthcheck ensures MySQL is ready before `app` starts
- `app` runs `docker/seed.php` before Apache to create admin/customer users with real bcrypt hashes
- MySQL init scripts auto-run from `docker/mysql/init/` on first boot

---

## Database Schema

Four tables: `users`, `books`, `orders`, `order_items`

- `order_items.unit_price` — price snapshot at time of purchase (preserves history even if book price changes)
- `orders.status` — ENUM: `pending | paid | shipped | cancelled`
- `users.role` — ENUM: `customer | admin`

---

## `includes/bootstrap.php` — Single Entry Choke Point

Required as the **very first statement** on every page. Contains:
1. `session_start()` (guarded with `PHP_SESSION_NONE` check)
2. Constants from Docker env vars: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `BOOKS_PER_PAGE`, `BASE_URL`
3. `spl_autoload_register()` mapping class names → `src/ClassName.php`
4. Global helper functions: `redirect()`, `e()` (htmlspecialchars), `flash()`

```php
require_once __DIR__ . '/../includes/bootstrap.php';      // public pages
require_once __DIR__ . '/../../includes/bootstrap.php';   // admin pages (one deeper)
```

---

## Shared Classes (`src/`)

### `Database.php` — PDO Singleton
- `getInstance(): PDO` — one connection per request, all models share it

### `Auth.php` — Authentication
- `check(): bool`
- `user(): ?array` — returns `['id','name','email','role']` from session
- `isAdmin(): bool`
- `attempt(string $email, string $password): bool`
- `login(array $user): void`
- `logout(): void`
- `requireLogin(): void` — redirects to login if not authenticated
- `requireAdmin(): void` — redirects/403 if not admin

### `User.php`, `Book.php`, `Cart.php`, `Order.php`
See inline doc comments in each file.

---

## Admin Protection

Every admin page starts with `Auth::requireAdmin()` — the only gate needed.

---

## Cart Nav Badge

`Cart::itemCount()` reads `$_SESSION['cart']` directly. Called once in `header.php`, shared by every page.

---

## Incremental Build Order

1. Docker + DB schema + seed books
2. `includes/bootstrap.php` + `src/Database.php`
3. `includes/header.php` + `includes/footer.php` + assets
4. `src/Book.php` + `public/index.php` (homepage)
5. `public/book.php`
6. `src/User.php` + `src/Auth.php` + login/register/logout
7. `src/Cart.php` + `public/cart.php` + `public/checkout.php`
8. `src/Order.php` + `public/orders.php`
9. All `public/admin/` pages

---

## Quick Start

```bash
docker compose up -d
# App:       http://localhost:8080
# phpMyAdmin: http://localhost:8081

# Admin:    admin@bookstore.com / admin123
# Customer: jane@example.com / password

# Reset everything (re-runs all seeds):
docker compose down -v && docker compose up -d
```
