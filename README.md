# مبادرة كشك وطن — استبيان احتياجات الطلبة الجامعيين (منصة إيمان)

Arabic RTL, mobile-first black-and-gold university student needs survey PWA and admin analytics dashboard built with **Laravel 13 (PHP 8.4)**, **SQLite**, **Vue 3**, **Vite**, and **Tailwind CSS v4**.

## Features

### 1. Survey Flow (`/`)
- **Official Branding & Hero:** Kushk Watan & Iman Jordanian logos, dark-gold Wattan Booth + graduate hero banner, Jordanian flag ribbon footer, and installable PWA (`manifest.webmanifest`, `sw.js`, PNG icons).
- **7 Structured Sections:**
  1. **البيانات الأساسية للطالب:** Full 4-part name, university ID, Jordanian university selector (+ custom option), faculty & major, academic year, phone number, and email.
  2. **الاحتياجات التدريبية:** Desired courses, skills to develop, delivery mode (in-person / online / hybrid), and preferred times.
  3. **المهارات المطلوبة لسوق العمل:** Multi-select across 10 core market skills + inline "أخرى، يرجى التوضيح".
  4. **التشغيل وفرص العمل:** Job search, practical training, part-time work, post-graduation jobs, and CV readiness.
  5. **الأفكار والمبادرات:** Project/initiative ideas, desired Kushk Watan services, and participation in activities.
  6. **قياس احتياجات الطلبة:** Skill-development challenges, under-served university areas, and optional notes.
  7. **الموافقة على استخدام البيانات:** Required data-usage & communication consent and unique registration confirmation code (`KW-YYYY-XXXX`).

### 2. Admin Dashboard (`/admin`)
- Protected by server-side Bearer token middleware (`admin.auth` returning `401` without login).
- **Default Admin Credentials (seeded):**
  - **Email:** `admin@iman.jo`
  - **Password:** `Admin@123456`
- **Analytics & Export:**
  - Total registrants, participating universities count, today & 7-day metrics
  - University & Faculty/Major breakdowns with interactive university filtering
  - Chart.js bar & doughnut charts for single-choice and multi-select questions
  - Searchable, paginated student database table + one-click UTF-8 BOM **Excel / CSV** export

## Local Setup

```bash
# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Create SQLite database, run migrations & seed all sections + admin user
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
