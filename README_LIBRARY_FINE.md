# Library Fine Management System (Laravel 10)

## Requirements
- PHP 8.1 or newer
- Composer
- MySQL (XAMPP or Laragon)
- PHP extensions enabled as required by Laravel

## Run on Windows
1. Extract the ZIP.
2. Start Apache and MySQL in XAMPP (Apache is optional for `artisan serve`; MySQL is required).
3. Open terminal in the `library_fine` folder.
4. Run:
   ```bash
   copy .env.example .env
   ```
   If `.env` already exists, keep it and edit its database values.
5. Create a MySQL database named `library_fine` in phpMyAdmin.
6. Set `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_fine
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Set the password if your MySQL root account has one.
7. Run:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```
8. Open http://127.0.0.1:8000

## Features
Dashboard totals, add/list/search/filter/edit/delete fine records, Paid/Pending status, server-side validation and pagination.
