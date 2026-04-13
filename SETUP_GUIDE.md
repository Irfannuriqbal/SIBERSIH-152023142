# 🚀 SIBERSIH - SETUP & RUNNING GUIDE

## 📋 PROJECT OVERVIEW

**SIBERSIH** adalah Sistem Pelaporan Sampah berbasis Laravel 13 dengan Docker, Bootstrap 5, dan MySQL.

### Technology Stack:

- **Backend:** Laravel 13.x, PHP 8.3.13
- **Frontend:** Bootstrap 5.3, Blade Templates
- **Database:** MySQL 8.0
- **Containerization:** Docker & Docker Compose
- **CI/CD:** GitHub Actions

---

## 🔧 SETUP INSTRUCTIONS

### 1. Clone Repository

```bash
git clone <repo-url>
cd sibersih
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Copy .env File

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Seed Database (Create Admin & Test Users)

```bash
php artisan db:seed --class=CreateAdminSeeder
```

### 7. Link Storage (For File Uploads)

```bash
php artisan storage:link
```

---

## 🐳 RUNNING WITH DOCKER

### Option A: Docker Compose (Recommended)

```bash
# Start containers
docker-compose up -d --build

# Run migrations inside container
docker-compose exec app php artisan migrate

# Run seeder inside container
docker-compose exec app php artisan db:seed --class=CreateAdminSeeder

# Access application
# - App: http://localhost:8000
# - PhpMyAdmin: http://localhost:8080
```

### Option B: Local Development (Without Docker)

```bash
# Start Laravel development server
php artisan serve

# In another terminal, start queue worker (optional)
php artisan queue:work
```

---

## 👥 DEFAULT USERS

After running seeder:

| Email                | Password    | Role  |
| -------------------- | ----------- | ----- |
| admin@sibersih.local | admin123456 | Admin |
| user1@sibersih.local | user123456  | User  |
| user2@sibersih.local | user123456  | User  |

---

## 📁 PROJECT STRUCTURE

```
sibersih/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ReportController.php
│   │   │   ├── ScheduleController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       └── ReportController.php
│   │   ├── Middleware/
│   │   │   ├── IsAdmin.php
│   │   │   └── IsUser.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Report.php
│   │   └── Schedule.php
│   └── Services/
│       └── FileUploadService.php
├── database/
│   ├── migrations/
│   │   ├── 2024_04_13_000001_add_role_to_users_table.php
│   │   ├── 2024_04_13_000002_create_reports_table.php
│   │   └── 2024_04_13_000003_create_schedules_table.php
│   └── seeders/
│       └── CreateAdminSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── reports/
│       │   ├── create.blade.php
│       │   ├── index.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       ├── schedules/
│       │   └── index.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── reports/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   └── profiles/
│       │       └── index.blade.php
│       └── dashboard.blade.php
├── routes/
│   ├── web.php
│   └── auth.php
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
├── .env.testing
└── .github/
    └── workflows/
        └── ci-cd.yml
```

---

## 🔐 KEY FEATURES

### User Features:

- ✅ Register & Login (Laravel Breeze)
- ✅ Create Report (with photo upload)
- ✅ Edit & Delete Own Reports
- ✅ View Report Status
- ✅ View Schedule
- ✅ Profile Management

### Admin Features:

- ✅ Dashboard (Statistics & Analytics)
- ✅ Manage All Reports
- ✅ Update Report Status
- ✅ Add Admin Notes
- ✅ Manage Schedules (CRUD)
- ✅ View User Reports

### Technical Features:

- ✅ File Upload Service (Local/S3 ready)
- ✅ Role-Based Access Control
- ✅ Database Relationships
- ✅ Query Scopes
- ✅ Docker Multi-Service Setup
- ✅ GitHub Actions CI/CD

---

## 🚀 DEPLOYMENT

### GitHub Actions Secrets Required:

```
EC2_HOST = your-ec2-ip-address
EC2_USER = ec2-user
EC2_SSH_PRIVATE_KEY = your-private-key-content
SLACK_WEBHOOK = your-slack-webhook-url (optional)
```

### Manual Deployment to EC2:

```bash
ssh ec2-user@your-ec2-ip
cd /var/www/sibersih
git pull origin main
composer install --no-dev
php artisan migrate --force
php artisan cache:clear
sudo systemctl restart php-fpm
```

---

## 📝 API ENDPOINTS

### Report Routes:

- `GET /reports` - List all reports
- `GET /reports/{id}` - Show report detail
- `GET /reports/create` - Show create form
- `POST /reports` - Store new report
- `GET /reports/{id}/edit` - Show edit form
- `PUT /reports/{id}` - Update report
- `DELETE /reports/{id}` - Delete report

### Admin Routes:

- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/reports` - List all reports
- `POST /admin/reports/{id}/status` - Update report status
- `POST /admin/reports/{id}/notes` - Add admin notes
- `GET /admin/schedules` - List schedules
- `POST /admin/schedules` - Create schedule
- `PUT /admin/schedules/{id}` - Update schedule
- `DELETE /admin/schedules/{id}` - Delete schedule

---

## 🔍 TESTING

### Run Tests:

```bash
php artisan test
```

### Run Tests with Coverage:

```bash
php artisan test --coverage
```

### Run Specific Test:

```bash
php artisan test tests/Feature/ReportControllerTest.php
```

---

## 📊 DATABASE DIAGRAM

```
Users (Laravel Breeze)
├── id (PK)
├── name
├── email (unique)
├── email_verified_at
├── password
├── role (enum: admin, user)
└── timestamps

Reports
├── id (PK)
├── user_id (FK → Users)
├── title
├── description
├── location
├── category (enum: organik, anorganik, berbahaya, lainnya)
├── photo_url
├── status (enum: pending, in_progress, processed, rejected)
├── admin_notes
├── processed_by (FK → Users)
├── processed_at
└── timestamps

Schedules
├── id (PK)
├── area
├── pickup_date
├── pickup_time
├── description
└── timestamps
```

---

## 🐛 TROUBLESHOOTING

### Issue: "SQLSTATE[HY000]: General error: 1030"

**Solution:** Increase memory limit in `.env`:

```
MEMORY_LIMIT=256M
```

### Issue: "File not found" for uploads

**Solution:** Run storage link:

```bash
php artisan storage:link
```

### Issue: CORS errors

**Solution:** Check `.env` APP_URL matches your domain

### Issue: Docker container exits immediately

**Solution:** Check logs:

```bash
docker-compose logs app
```

---

## 📞 SUPPORT & DOCUMENTATION

- **Laravel Docs:** https://laravel.com/docs
- **Bootstrap Docs:** https://getbootstrap.com/docs
- **Docker Docs:** https://docs.docker.com
- **GitHub Actions:** https://docs.github.com/en/actions

---

**Last Updated:** 2024
**Version:** 1.0.0
**License:** MIT
