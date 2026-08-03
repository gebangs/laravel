# Database Setup Guide for Agile Agency Laravel

## 📋 Prerequisites

Make sure you have:
- MySQL 5.7+ or MariaDB 10.3+ installed
- PHP with MySQL extension enabled
- Laravel project configured

## 🔧 Option 1: Using Laravel Migrations (Recommended)

### Step 1: Configure Database Connection

Edit your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agile_agency
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 2: Create Database

Create the database manually in MySQL:

```sql
CREATE DATABASE agile_agency CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use MySQL command line:
```bash
mysql -u root -p -e "CREATE DATABASE agile_agency CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 3: Run Migrations

Run all migrations to create tables:

```bash
php artisan migrate
```

### Step 4: (Optional) Seed Sample Data

If you have seeders created:

```bash
php artisan db:seed
```

## 🔧 Option 2: Using SQL File Directly

### Step 1: Create Database

```sql
CREATE DATABASE agile_agency CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 2: Import SQL File

Using MySQL command line:

```bash
mysql -u root -p agile_agency < database/agile_agency_schema.sql
```

Or using phpMyAdmin:
1. Open phpMyAdmin
2. Select `agile_agency` database
3. Click "Import" tab
4. Choose `database/agile_agency_schema.sql` file
5. Click "Go"

## 📊 Database Schema Overview

### Tables Created:

| Table | Description |
|-------|-------------|
| `services` | Company services offered |
| `portfolios` | Portfolio/projects showcase |
| `team_members` | Team member profiles |
| `pricing_plans` | Pricing packages |
| `clients` | Client logos and testimonials |
| `contact_messages` | Contact form submissions |
| `settings` | Site configuration settings |
| `sliders` | Homepage slider content |
| `users` | Admin users (Laravel default) |
| `password_reset_tokens` | Password resets (Laravel default) |
| `sessions` | User sessions (Laravel default) |

## 🎯 Sample Data Included

The SQL file includes sample data for:
- ✅ 4 Services
- ✅ 3 Team Members  
- ✅ 3 Pricing Plans
- ✅ 9 Site Settings

## 🔍 Verify Installation

Check if tables were created:

```sql
USE agile_agency;
SHOW TABLES;
```

Check sample data:

```sql
SELECT * FROM services;
SELECT * FROM team_members;
SELECT * FROM pricing_plans;
SELECT * FROM settings;
```

## 🚀 Next Steps

After database setup:

1. **Update Models** - Already created in `app/Models/`
2. **Create Controllers** - For CRUD operations
3. **Update Views** - Connect frontend to database
4. **Setup Admin Panel** - Manage content from admin dashboard
5. **Configure File Uploads** - For images and media

## ⚙️ Environment Configuration

Make sure your `.env` file has these settings:

```env
APP_NAME="Agile Agency"
APP_ENV=local
APP_KEY=base64:... # Generate with: php artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agile_agency
DB_USERNAME=root
DB_PASSWORD=your_password

FILESYSTEM_DISK=public
```

## 📝 Notes

- All tables use `utf8mb4` character set for full Unicode support
- Timestamps (`created_at`, `updated_at`) are included in all tables
- Boolean fields use `TINYINT(1)` for MySQL compatibility
- JSON columns require MySQL 5.7+ or MariaDB 10.3+
- Indexes are added for better query performance

## 🆘 Troubleshooting

### Migration Error: "Database does not exist"
→ Create the database first before running migrations

### Connection Error: "Access denied"
→ Check your `.env` credentials and MySQL user permissions

### Character Encoding Issues
→ Ensure database uses `utf8mb4_unicode_ci` collation

### JSON Column Error
→ Upgrade to MySQL 5.7+ or use TEXT column instead

---

For more help, check Laravel documentation: https://laravel.com/docs/migrations
