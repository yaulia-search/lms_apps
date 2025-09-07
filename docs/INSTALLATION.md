# Installation Guide - LMS Application

## Table of Contents
- [System Requirements](#system-requirements)
- [Quick Start (Demo Mode)](#quick-start-demo-mode)
- [Full Laravel Installation](#full-laravel-installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [Troubleshooting](#troubleshooting)

## System Requirements

### Minimum Requirements
- **PHP**: 8.1 or higher
- **Composer**: Latest version
- **Database**: MySQL 5.7+ or MariaDB 10.3+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Node.js**: 16+ (for asset compilation)
- **NPM**: 8+ or Yarn 1.22+

### Recommended Requirements
- **PHP**: 8.2+
- **Memory**: 512MB+ RAM
- **Storage**: 1GB+ free space
- **SSL Certificate**: For production deployment

## Quick Start (Demo Mode)

For immediate testing without Laravel dependencies:

1. **Navigate to project directory**
   ```bash
   cd /Users/admin/2nd_project/lms-app
   ```

2. **Start PHP development server**
   ```bash
   php -S localhost:8000 -t public
   ```

3. **Access the demo**
   - Open browser to `http://localhost:8000`
   - Demo includes all features with mock data
   - No database or Laravel setup required

### Demo Features Available
- ✅ Course browsing and details
- ✅ User authentication simulation
- ✅ Student and instructor dashboards
- ✅ Course creation forms
- ✅ Responsive design testing
- ✅ All UI/UX components

## Full Laravel Installation

### Step 1: Install Dependencies

```bash
# Navigate to project directory
cd /Users/admin/2nd_project/lms-app

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### Step 2: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 3: Configure Environment Variables

Edit `.env` file with your settings:

```env
# Application
APP_NAME="LMS Application"
APP_ENV=local
APP_KEY=base64:your-generated-key
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms_app
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Mail Configuration (Optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

# File Storage
FILESYSTEM_DISK=local
```

## Database Setup

### Option 1: MySQL/MariaDB

1. **Create Database**
   ```sql
   CREATE DATABASE lms_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Create Database User** (Optional but recommended)
   ```sql
   CREATE USER 'lms_user'@'localhost' IDENTIFIED BY 'secure_password';
   GRANT ALL PRIVILEGES ON lms_app.* TO 'lms_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

### Option 2: SQLite (Development Only)

Update `.env`:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

Create database file:
```bash
touch database/database.sqlite
```

### Run Migrations

```bash
# Run database migrations
php artisan migrate

# (Optional) Seed with sample data
php artisan db:seed
```

## Configuration

### Storage Setup

```bash
# Create symbolic link for public storage
php artisan storage:link

# Set proper permissions
chmod -R 755 storage bootstrap/cache
```

### Asset Compilation

```bash
# Development build
npm run dev

# Production build
npm run build

# Watch for changes (development)
npm run dev -- --watch
```

### Cache Configuration

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Default User Accounts

Create default users for testing:

```bash
php artisan tinker
```

```php
// Admin User
\App\Models\User::create([
    'name' => 'System Administrator',
    'email' => 'admin@lms.local',
    'password' => bcrypt('admin123'),
    'role' => 'admin',
    'email_verified_at' => now()
]);

// Instructor
\App\Models\User::create([
    'name' => 'John Instructor',
    'email' => 'instructor@lms.local',
    'password' => bcrypt('instructor123'),
    'role' => 'instructor',
    'email_verified_at' => now()
]);

// Student
\App\Models\User::create([
    'name' => 'Jane Student',
    'email' => 'student@lms.local',
    'password' => bcrypt('student123'),
    'role' => 'student',
    'email_verified_at' => now()
]);
```

## Starting the Application

### Development Server

```bash
# Laravel development server
php artisan serve

# Custom host and port
php artisan serve --host=0.0.0.0 --port=8080
```

### Production Deployment

1. **Web Server Configuration**
   - Point document root to `/public` directory
   - Configure URL rewriting for Laravel

2. **Environment Settings**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

3. **Optimize Application**
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## Troubleshooting

### Common Issues

#### 1. Permission Errors
```bash
# Fix storage permissions
sudo chown -R www-data:www-data storage bootstrap/cache
chmod -R 755 storage bootstrap/cache
```

#### 2. Database Connection Failed
- Verify database credentials in `.env`
- Ensure database server is running
- Check firewall settings
- Test connection: `php artisan tinker` then `DB::connection()->getPdo()`

#### 3. Composer Install Fails
```bash
# Clear composer cache
composer clear-cache

# Update composer
composer self-update

# Install with verbose output
composer install -v
```

#### 4. NPM Install Issues
```bash
# Clear npm cache
npm cache clean --force

# Delete node_modules and reinstall
rm -rf node_modules package-lock.json
npm install
```

#### 5. Storage Link Error
```bash
# Remove existing link
rm public/storage

# Recreate storage link
php artisan storage:link
```

#### 6. File Upload Issues
- Check `upload_max_filesize` in `php.ini`
- Verify `post_max_size` setting
- Ensure storage directory is writable
- Check disk space

### Performance Optimization

#### PHP Configuration
```ini
# php.ini recommendations
memory_limit = 256M
max_execution_time = 300
upload_max_filesize = 50M
post_max_size = 50M
max_file_uploads = 20
```

#### Database Optimization
```sql
-- Add indexes for better performance
ALTER TABLE courses ADD INDEX idx_status_featured (status, is_featured);
ALTER TABLE lessons ADD INDEX idx_course_order (course_id, order);
ALTER TABLE enrollments ADD INDEX idx_user_course (user_id, course_id);
```

## Verification

### Test Installation

1. **Access Application**
   - Visit `http://localhost:8000`
   - Verify homepage loads correctly

2. **Test Authentication**
   - Register new user
   - Login with credentials
   - Access dashboard

3. **Test Core Features**
   - Browse courses
   - Create course (as instructor)
   - Enroll in course (as student)
   - Upload files

### Health Check Commands

```bash
# Check application status
php artisan about

# Test database connection
php artisan migrate:status

# Verify storage link
ls -la public/storage

# Check queue workers (if using)
php artisan queue:work --once
```

## Next Steps

After successful installation:

1. Review [API Documentation](API.md)
2. Read [User Guide](USER_GUIDE.md)
3. Check [Database Schema](DATABASE.md)
4. Explore [Development Guide](DEVELOPMENT.md)

---

**Need Help?**
- Check the [FAQ](FAQ.md)
- Review [Troubleshooting Guide](TROUBLESHOOTING.md)
- Create an issue in the repository
