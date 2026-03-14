# Laravel Backend for React Frontend

This backend provides RESTful API endpoints and database seeders for **Students Enrolled**, **Courses Offered**, and **School Days** (academic calendar), so the React frontend can consume real data.

## Quick start (recommended)

From the **project root** in PowerShell:

```powershell
.\backend\run.ps1
```

This will create `.env` and the SQLite database if needed, run migrations, and start the API at **http://localhost:8000**. Keep that window open. In another terminal run `npm run dev` to start the React app. The frontend proxies `/api` to the backend.

---

## "Could not open input file: artisan"

This folder only contains **your** API code (controllers, models, routes, migrations). The Laravel framework and `artisan` are not included. Do this **once** to get a full Laravel app:

### One-time setup (from project root, e.g. `C:\Users\arnzl\new_front-end`)

In **PowerShell** (run as normal user):

```powershell
cd c:\Users\arnzl\new_front-end

# 1) Create a full Laravel app in a temp folder
composer create-project laravel/laravel backend-temp --prefer-dist

# 2) Add API + Sanctum (Laravel 11)
cd backend-temp
php artisan install:api
cd ..

# 3) Copy YOUR code into the Laravel app (overwrites default api.php)
Copy-Item backend\app\Http\Controllers\Api\* backend-temp\app\Http\Controllers\Api\ -Force
Copy-Item backend\app\Models\* backend-temp\app\Models\ -Force
Copy-Item backend\database\migrations\* backend-temp\database\migrations\ -Force
Copy-Item backend\database\seeders\* backend-temp\database\seeders\ -Force
Copy-Item backend\routes\api.php backend-temp\routes\api.php -Force

# 4) Replace backend with the runnable app (optional: rename old backend to backend-old first)
Rename-Item backend backend-old
Rename-Item backend-temp backend
cd backend
```

Then in the **backend** folder:

```powershell
# 5) Create .env and DB (SQLite is easiest)
copy .env.example .env
php artisan key:generate
# For SQLite: create empty file database\database.sqlite, then in .env set DB_CONNECTION=sqlite and comment out DB_DATABASE/USER/PASSWORD

# 6) Run migrations and seed
php artisan migrate
php artisan db:seed

# 7) Start the server
php artisan serve
```

Leave `php artisan serve` running. Your React app (with `npm run dev`) will proxy `/api` to `http://localhost:8000` so sign up and login work.

### "Internal Server Error" when signing up or logging in

Usually the database or Sanctum tables are missing. In the **backend** folder run:

```powershell
php artisan migrate
```

Then try again. If it still fails, check:

- `.env` exists and has `APP_KEY` (run `php artisan key:generate`).
- Database is set: for SQLite create `database\database.sqlite` and set `DB_CONNECTION=sqlite` in `.env`; for MySQL set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- Laravel Sanctum is installed: `composer require laravel/sanctum` and run migrations.

---

## Requirements

- PHP 8.2+
- Composer
- MySQL / MariaDB or SQLite

## Setup (if you already have a full Laravel app here)

### 1. Configure environment

- Copy `.env.example` to `.env` and set `APP_KEY`, `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- For SQLite: `DB_CONNECTION=sqlite`, create `database/database.sqlite`.

### 2. Run migrations

```bash
php artisan migrate
```

### 3. Run seeders

```bash
php artisan db:seed
```

This will create:

- **Departments** – 6 departments (CCS, MATH, ENG, SCI, PE, BUS).
- **Courses** – 22 courses across departments (meets “minimum 20 courses”).
- **Students** – 500 student records with demographic fields (name, DOB, gender, address, region, nationality, ethnicity, program_code, year_level, etc.).
- **School days** – Academic calendar for 2024–2025: class days, weekends, holidays (e.g. Independence Day, Christmas), and events (e.g. Foundation Day, Commencement).
- **Enrollments** – Sample enrollments linking students to courses.
- **Attendance records** – Sample attendance for the last 14 class days (so dashboard stats show non-zero rates).

### 4. CORS (for React frontend)

If the React app runs on a different origin (e.g. `http://localhost:5173`), configure CORS in Laravel:

- In `config/cors.php`, set `paths` to include `api/*` and allow your frontend origin in `allowed_origins`.
- Or use the default Laravel CORS config and add your frontend URL to `allowed_origins`.

## Authentication (Laravel Sanctum)

The API uses **Laravel Sanctum** for token-based authentication.

1. Install Sanctum (if not already): `composer require laravel/sanctum`
2. Run migrations (includes `users` and `personal_access_tokens`): `php artisan migrate`
3. Seed a test user: `php artisan db:seed` (creates `admin@example.com` / `password`)

**Auth endpoints:**

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/register` | Register: `username`, `email`, `password`, `password_confirmation` |
| POST | `/api/auth/login` | Login: `email`, `password` → returns `user` and `token` |
| POST | `/api/auth/logout` | Logout (requires `Authorization: Bearer <token>`) |
| GET | `/api/auth/me` | Current user (requires Bearer token) |

All dashboard and data endpoints require the Bearer token. The React app stores the token and sends it in the `Authorization` header.

## RESTful API Endpoints

Base URL: `http://your-backend-url/api` (or use Vite proxy so the frontend uses `/api`).

All endpoints below require authentication (Bearer token) unless noted.

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/dashboard/stats` | Dashboard stats: students enrolled, by program, attendance by day (last 14 class days). |
| GET | `/api/students` | Paginated list of students. Query: `?program_code=BSIT`, `year_level=1`, `status=active`, `search=...`, `per_page=15`. |
| GET | `/api/students/{id}` | Single student with enrolled courses. |
| GET | `/api/courses` | All courses (with department). Query: `?department_id=`, `department_code=`, `status=`, `semester=`. |
| GET | `/api/courses/{id}` | Single course with department. |
| GET | `/api/departments` | All departments with course count. |
| GET | `/api/departments/{id}` | Single department with courses. |
| GET | `/api/school-days` | Paginated school days. Query: `?academic_year=`, `semester=`, `day_type=`, `from=`, `to=`, `per_page=50`. |
| GET | `/api/school-days/calendar` | Calendar view: `?from=YYYY-MM-DD&to=YYYY-MM-DD` (holidays, events, class days). |
| GET | `/api/school-days/{id}` | Single school day. |

All responses are JSON. Paginated responses follow Laravel’s default pagination structure (`data`, `current_page`, `last_page`, etc.).

## Frontend integration

In the React app, set the API base URL (e.g. in `.env`):

```env
VITE_API_URL=http://localhost:8000/api
```

The existing `src/api/client.js` uses `VITE_API_URL` and sends requests with `credentials: 'include'`. Use it to call the endpoints above, e.g.:

- `api.get('/students')`
- `api.get('/courses')`
- `api.get('/school-days?academic_year=2024-2025')`
- `api.get('/dashboard/stats')`

You can switch the dashboard charts hook from mock data to `api.get('/dashboard/stats')` when the backend is running.
