# Laravel Bootstrap Practice

A small practice project for building pages with **Laravel Blade** and **Bootstrap 5**. It includes a Bootstrap modal showcase and a simple interactive counter.

## Tech stack

- PHP 8.2+
- Laravel 12
- Blade templates
- Bootstrap 5.3 and Bootstrap Icons
- Vite, Node.js, and npm

Bootstrap is installed through npm and bundled with Vite. The shared Blade layout is `resources/views/layouts/app.blade.php`; individual pages extend that layout and place page-specific JavaScript in the Vite build.

## Pages

| URL | Page |
| --- | --- |
| `/` | Laravel welcome page |
| `/test` | Interactive counter practice |
| `/modals` | Bootstrap modal examples, including centered and scrollable modals, popovers, and tooltips |

## Requirements

Install PHP 8.2 or newer, Composer, and Node.js with npm.

## Getting started

Clone the repository and install its dependencies:

```bash
git clone https://github.com/EmunAsDev/Laravel-Bootstrap-Practice.git
cd Laravel-Bootstrap-Practice
composer install
npm install
```

Set up the local environment and SQLite database:

```bash
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
```

If `database/database.sqlite` already exists, skip the `touch` command. Then build the frontend assets:

```bash
npm run build
```

Start the Laravel development server:

```bash
php artisan serve
```

Open the URL printed by Artisan (usually `http://127.0.0.1:8000`). To work on frontend assets with Vite's hot reload, run `npm run dev` in a second terminal instead of `npm run build`.

## Running tests

```bash
php artisan test
```

## Learning resources

- [Laravel documentation](https://laravel.com/docs)
- [Blade documentation](https://laravel.com/docs/blade)
- [Bootstrap documentation](https://getbootstrap.com/docs/5.3/)
