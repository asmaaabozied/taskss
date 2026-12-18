# استبيان احتياجات الطلبة الجامعيين — Iman University Survey

Arabic RTL mobile-first university student needs survey web application and admin analytics dashboard built with **Laravel (PHP)**, **SQLite**, **Vue 3**, **Vite**, and **Tailwind CSS**.

## Features

### 1. Survey Flow (`/`)
- **Arabic RTL, Mobile-First Black & Gold Theme** matching the Kushk Watan / Iman Jordanian design (centered phone-size card on desktop, full viewport on mobile).
- **11-Screen Experience:**
  - Start screen (`استبيان احتياجات الطلبة الجامعيين`)
  - 8 individual question screens (`1/8` to `8/8`) with top progress bar and back button
  - Questions 1–7: single choice; Question 8: optional free-text feedback
  - Analyzing data loading screen (`جاري تحليل البيانات...`)
  - Thank-you confirmation screen (`شكراً لك!`)
- **Database-Driven & Validated:** Questions and options are stored in SQLite (`surveys`, `questions`, `options`, `responses`, `answers`) and loaded via API. All 8 answers are validated and saved atomically in one request.

### 2. Admin Dashboard (`/admin`)
- Protected by token-based login (`admin_tokens`).
- **Default Admin Credentials (seeded):**
  - **Email:** `admin@iman.jo`
  - **Password:** `Admin@123456`
- **Analytics & Export:**
  - Total, daily, and 7-day response counters
  - Interactive Chart.js bar and doughnut charts for Questions 1–7
  - Free-text notes feed for Question 8
  - Searchable, paginated table of all responses
  - One-click **Excel / CSV** download (UTF-8 with BOM for proper Arabic rendering in Microsoft Excel)

## Local Setup

```bash
# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Create SQLite database, run migrations & seed the 8 questions + admin user
touch database/database.sqlite
php artisan migrate --seed

# 4. Build Vue 3 + Tailwind CSS assets
npm run build

# 5. Start the Laravel server
php artisan serve
```

Then open:
- Survey: `http://127.0.0.1:8000/`
- Admin Dashboard: `http://127.0.0.1:8000/admin`

## API Endpoints

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/v1/survey` | Fetch active survey with ordered questions and options |
| `POST` | `/v1/responses` | Validate and save all survey answers in one transaction |
| `POST` | `/v1/admin/login` | Authenticate admin and issue Bearer token |
| `POST` | `/v1/admin/logout` | Revoke current admin token |
| `GET` | `/v1/admin/me` | Get authenticated admin profile |
| `GET` | `/v1/admin/stats` | Summary metrics and per-question chart data |
| `GET` | `/v1/admin/responses` | Paginated, searchable list of all responses |
| `GET` | `/v1/admin/export` | Download UTF-8 BOM CSV file for Excel |
