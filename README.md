# SPStore - E-commerce Platform

Ứng dụng thương mại điện tử được xây dựng với Laravel 12 và Tailwind CSS 4.

## Quick Start

```bash
# Clone và cài đặt
git clone <repository-url> spstore
cd spstore

# Cài dependencies
composer install
npm install

# Cấu hình
cp .env.example .env
php artisan key:generate

# Database (chọn 1 trong 2)
# Option A: Docker (PostgreSQL + Redis)
docker compose up -d

# Option B: SQLite
touch database/database.sqlite
# Sửa .env: DB_CONNECTION=sqlite

# Migrate và seed
php artisan migrate --seed
php artisan storage:link

# Chạy
composer run dev
```

Truy cập: http://127.0.0.1:8000

## Tài khoản mẫu

| Email | Password | Role |
|-------|----------|------|
| admin@example.com | password | Admin |
| manager@example.com | password | Manager |
| staff@example.com | password | Staff |
| customer@example.com | password | Customer |

## Công nghệ

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Tailwind CSS 4, Vite 7
- **Database**: PostgreSQL 16 / SQLite
- **Cache**: Redis 7 / File

## Tính năng chính

### Đã hoàn thành ✅
- Authentication (Đăng ký, Đăng nhập, Đăng xuất)
- Authorization (4 Roles, 10+ Permissions)
- Product Management (CRUD, Images, Stock)
- Category Management (CRUD, Nested)
- Shopping Cart (Guest + User)
- Staff Dashboard & Inventory
- Admin Dashboard

### Đang phát triển 🔄
- Checkout Flow
- Order Management
- User Profile
- Coupon System

## Tài liệu

| Document | Mô tả |
|----------|-------|
| [Project Overview](docs/PROJECT_OVERVIEW.md) | Tổng quan dự án |
| [Database Schema](docs/DATABASE_SCHEMA.md) | Cấu trúc database |
| [Routes](docs/ROUTES.md) | Danh sách routes |
| [Authorization](docs/AUTHORIZATION.md) | Hệ thống phân quyền |
| [Features](docs/FEATURES.md) | Danh sách tính năng |
| [Setup Guide](docs/SETUP.md) | Hướng dẫn cài đặt |
| [TODO](docs/TODO.md) | Các việc cần làm |

## Cấu trúc thư mục

```
spstore/
├── app/
│   ├── Http/Controllers/    # Controllers
│   ├── Http/Middleware/     # Auth middleware
│   ├── Http/Requests/       # Form validation
│   └── Models/              # Eloquent models
├── database/
│   ├── migrations/          # Database schema
│   ├── seeders/             # Sample data
│   └── factories/           # Model factories
├── docs/                    # Documentation
├── resources/views/         # Blade templates
├── routes/web.php           # Route definitions
└── tests/                   # Test files
```

## Lệnh hữu ích

```bash
# Development
composer run dev          # Chạy server + vite + queue
php artisan serve         # Chỉ chạy server

# Database
php artisan migrate       # Chạy migrations
php artisan db:seed       # Seed data
php artisan migrate:fresh --seed  # Reset database

# Cache
php artisan cache:clear
php artisan config:clear

# Testing
php artisan test
```

## License

MIT License
