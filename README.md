# Task Management System

A Laravel-based task management system developed
as part of the Ionbit training program.

## Features

- User authentication using Laravel Breeze.
- Login, registration and logout.
- Role-based access control.
- Admin, Manager and Employee roles.
- Active and inactive account protection.
- Protected dashboard routes.
- Database migrations and Eloquent relationships.
- Database factories and seeders.

## Technologies

- Laravel
- PHP
- MySQL
- Laravel Breeze
- Blade
- Tailwind CSS

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure the MySQL database in the .env file.

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

## Testing

```bash
php artisan test
```

Latest test results:
28 tests passed with 64 assertions.

## Demo Accounts

| Role | Email |
| --- | --- |
| Admin | admin@ionbit.test |
| Manager | manager1@ionbit.test |
| Employee | employee1@ionbit.test |

Demo accounts are created using the database seeder.
Default demo password: `password`

These accounts are for local testing only.

## Developer

Yaqeen