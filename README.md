# MVP Auth (Laravel + Tailwind) — PDO + Sessions
# Author
Christian Carlo R. Dela Peña
August 12, 2025

## Overview
Minimal secure login/registration with dashboard CRUD for `users`. Uses PDO prepared statements for DB queries, `password_hash()` and `password_verify()` for passwords, Blade escaping for XSS protection, CSRF tokens and session timeout middleware.

## Setup (local)
1. Clone repo.
2. Install PHP dependencies and Database:
   ```bash
   composer install
   sudo apt install mysql-server
   ```
3. Copy .env and set DB:
  ```bash
    cp .env.example .env
    # edit .env and set DB_DATABASE, DB_USERNAME, DB_PASSWORD
    php artisan key:generate
  ```
4. Create database and import schema:
  ```bash
    # MySQL example
    mysql -u root -p
    CREATE DATABASE larvel;
    exit
    mysql -u root -p mvp_auth < database.sql
  ```
5. Install node deps and build assets:
```bash
  npm install
  npm run dev
```
6. Serve:
```bash
  php artisan serve --host=127.0.0.1 --port=8000
```
7. Visit http://127.0.0.1:8000.



