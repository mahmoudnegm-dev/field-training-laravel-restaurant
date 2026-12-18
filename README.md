# Unit 21 — Restaurant Menu & Management Portal

> **School Field Training project** - Grade 3, Semester 1 (Programming specialization).
> Unit 21 - Restaurant menu and management portal, built with Laravel 12 and MySQL.

A Laravel application that gives a restaurant a public menu page and a private portal for managing the menu: categories, meals and prices.

## What is inside

- **Public menu** at `/` — every category with its meals and prices, in a responsive card layout.
- **Authentication** — register, log in, log out, password reset (Laravel Breeze, Blade stack).
- **Dashboard** at `/dashboard` — totals for categories and meals, average price, biggest category, latest meals.
- **Categories** at `/categories` — list, create and delete categories, with the meal count for each one.
- **Meals** at `/meals` — list, create and delete meals, each one tied to a category.
- **SQL file** at `database/restaurant_db.sql` — full MySQL schema plus demo data, for environments where `php artisan migrate` cannot run.

Every management page is protected by the `auth` middleware, so guests are redirected to the login page.

## Requirements

- PHP 8.2 or newer with the usual Laravel extensions (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`)
- Composer 2
- MySQL 5.7+ or MariaDB 10.3+
- Node.js 18+ only if you want to rebuild the CSS and JavaScript

## Setup

The `vendor` folder is not committed, so run `composer install` first.

```bash
cp .env.example .env
php artisan key:generate
```

Create an empty database named `restaurant_db`, then check the database block in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_db
DB_USERNAME=root
DB_PASSWORD=
```

Run the migrations and the demo data:

```bash
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

### If migrations cannot run

Import `database/restaurant_db.sql` (phpMyAdmin: Import, or `mysql -u root restaurant_db < database/restaurant_db.sql`). The file creates the database, all tables and the demo data, and it marks the migrations as already run, so `php artisan migrate` stays a no-op afterwards.

### Demo account

```
Email:    admin@restaurant.test
Password: password
```

Change it or register a new account before using the project anywhere real.

## Pages

| Method | URL | Name | Access |
| --- | --- | --- | --- |
| GET | `/` | home | public |
| GET | `/dashboard` | dashboard | signed in |
| GET | `/categories` | categories.index | signed in |
| POST | `/categories` | categories.store | signed in |
| DELETE | `/categories/{category}` | categories.destroy | signed in |
| GET | `/meals` | meals.index | signed in |
| POST | `/meals` | meals.store | signed in |
| DELETE | `/meals/{meal}` | meals.destroy | signed in |
| GET | `/login`, `/register` | login, register | guests |

## Database

`categories`

| Column | Type | Notes |
| --- | --- | --- |
| id | bigint unsigned | primary key |
| name | varchar(255) | required, unique |
| created_at, updated_at | timestamp | |

`meals`

| Column | Type | Notes |
| --- | --- | --- |
| id | bigint unsigned | primary key |
| category_id | bigint unsigned | foreign key to `categories.id`, cascades on delete |
| name | varchar(255) | required |
| price | decimal(8,2) | required, numeric, not negative |
| created_at, updated_at | timestamp | |

`Category` has many `Meal` (`meals()`), and `Meal` belongs to `Category` (`category()`).

## Validation

- Category name: required, at least 2 characters, unique in `categories`.
- Meal category: required and must exist in `categories` (`exists:categories,id`).
- Meal name: required, at least 2 characters.
- Meal price: required, numeric, between 0 and 999999.99.

## Project structure

```
app/Http/Controllers/HomeController.php        public menu
app/Http/Controllers/DashboardController.php   dashboard totals
app/Http/Controllers/CategoryController.php    index / store / destroy
app/Http/Controllers/MealController.php        index / store / destroy
app/Models/Category.php                        $fillable, meals()
app/Models/Meal.php                            $fillable, category()
database/migrations/2026_12_18_000001_create_categories_table.php
database/migrations/2026_12_18_000002_create_meals_table.php
database/restaurant_db.sql                     MySQL schema and demo data
resources/views/layouts/admin.blade.php        management layout with sidebar
resources/views/layouts/public.blade.php       public menu layout
resources/views/layouts/guest.blade.php        login and register layout
resources/views/home.blade.php                 menu cards
resources/views/categories/index.blade.php     category form and table
resources/views/meals/index.blade.php          meal form and table
resources/views/dashboard.blade.php            dashboard
resources/css/app.css                          design system (Tailwind layers)
routes/web.php                                 all routes
tests/Feature/MenuTest.php                     feature tests for the menu
```

## Tests

```bash
php artisan test
```

The suite covers the public menu, guest redirection, creating a category and a meal, the `exists:categories,id` rule, cascade delete, and the Breeze profile tests.

## Styling

Tailwind CSS is compiled into `public/build`, which is not committed. Build the assets once with:

```bash
npm install
npm run build
```

## بالعربي بسرعة

1. شغّل `composer install` الأول (مجلد `vendor` مش مرفوع). بعدين `cp .env.example .env` ثم `php artisan key:generate`.
   وكمان `npm install && npm run build` عشان ملفات التصميم في `public/build`.
2. اعمل داتابيز اسمها `restaurant_db` وظبط بياناتها في `.env`.
3. `php artisan migrate --seed` ثم `php artisan serve`.
4. لو الـmigrate مش شغال: استورد `database/restaurant_db.sql` من phpMyAdmin.
5. الدخول: `admin@restaurant.test` / `password`.

Designed by Mahmoud Negm
