# Task Tracker

CodeIgniter 3 task management app with AJAX, DataTables, CodeIgniter Hooks, and auth.

## Features

- Register / Login with session auth
- Dashboard with task CRUD (AJAX)
- DataTables with search, export (CSV, Excel, PDF, Print)
- Auto-create a random task on login (via hook)
- Client-side password validation
- Past due-date blocked

## Requirements

- PHP >= 7.4
- MySQL / MariaDB
- XAMPP or similar LAMP stack
- Composer (optional)

## Setup

1. Clone or download this repo to `htdocs/TaskTracker`
2. Create database: `task_tracker`
3. Import schema: `database.sql`
4. Configure DB credentials in `application/config/database.php` (default: user `root`, no password)
5. Set `$config['base_url']` in `application/config/config.php` if needed
6. Enable hooks (already set): `$config['enable_hooks'] = TRUE`
7. Start Apache + MySQL in XAMPP
8. Open `http://localhost/TaskTracker/` (redirects to login)

## Default Route

- Login: `http://localhost/TaskTracker/index.php/auth/login`
- Register: `http://localhost/TaskTracker/index.php/auth/register`

## Project Structure

```
application/
  config/        - Hooks, routes, DB, autoload, config
  controllers/   - Auth, Dashboard
  models/        - User_model, Task_model
  views/         - login, register, dashboard
  hooks/         - LoginHook.php
database.sql     - Schema
```

## Notes

- Session path requires `application/cache/` to be writable
- CSRF protection is disabled (`$config['csrf_protection'] = FALSE`)
- **No default credentials provided** — users must create an account using the Register page
