# Hospital Management System (HMS) - PHP + MySQL Demo

Quick demo scaffold to reproduce the UI/flow from your screenshots.

## What I added
- `index.php` - public homepage and links to login
- `auth/login.php` - simple login form (role select)
- `admin/dashboard.php`, `doctor/dashboard.php`, `user/dashboard.php` - role dashboards
- `appointments/book.php` - simple appointment booking form
- `includes/config.php`, `includes/db.php` - DB config + PDO connection
- `assets/css/style.css` - minimal styles
- `sql/hms.sql` - schema + sample data
- `Dockerfile`, `docker-compose.yml` - run PHP + MySQL with Docker

## Two ways to run this project

Option A — Standalone PHP (manual install)
1. Install PHP on Windows and add `C:\php` to your PATH (see earlier instructions).
2. Ensure `pdo_mysql` is enabled in `php.ini`.
3. Import `sql/hms.sql` into MySQL (phpMyAdmin or MySQL CLI).
4. Update DB credentials in `includes/config.php` if needed.
5. Start PHP built-in server (from project folder):

```powershell
php -S localhost:8000
```

6. Open http://localhost:8000/index.php

Option B — Docker (recommended if you don't want to install PHP locally)
1. Install Docker Desktop for Windows.
2. From this project folder run (PowerShell or Terminal):

```powershell
docker compose up --build
```

3. The MySQL container will initialize the database using `sql/hms.sql`.
4. Open http://localhost:8000/index.php

Default DB credentials for MySQL service (in docker-compose.yml):
- root user password: `rootpassword`
- database: `hms_demo`

Update `includes/config.php` if you need to change DB host/user/password. When running with Docker compose the DB host inside `web` service is `db` so use these settings in `includes/config.php` if necessary:

```php
define('DB_HOST','db');
define('DB_NAME','hms_demo');
define('DB_USER','root');
define('DB_PASS','rootpassword');
```

## Setup
1. Create the database and sample data:

```sql
-- from MySQL shell or phpMyAdmin import the file:
SOURCE /path/to/sql/hms.sql;
```

2. Update DB credentials in `includes/config.php` if needed.
3. Start PHP built-in server for quick test (from project dir):

```bash
php -S localhost:8000
```

4. Open `http://localhost:8000/index.php` in your browser.

## Demo accounts
- Admin: `admin@hms.test` / `admin123`
- Doctor: `karthik@hms.test` / `doctor123`
- Patient: `anjan@hms.test` / `user123`

## Next steps I can do for you
- Implement full admin CRUD pages, search, session logs.
- Replace MD5 password storage with `password_hash` and registration flow.
- Improve UI to exactly match screenshots with the same theme.

Tell me which next step you want me to implement first.
