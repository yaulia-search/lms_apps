
Fatal error: Uncaught Error: Class "Illuminate\Foundation\Application" not found in /Users/admin/2nd_project/lms-app/bootstrap/app.php:7 Stack trace: #0 /Users/admin/2nd_project/lms-app/public/index.php(47): require_once() #1 {main} thrown in /Users/admin/2nd_project/lms-app/bootstrap/app.php on line 7# Database Schema Documentation - LMS Application

## Table of Contents
- [Database Overview](#database-overview)
- [Entity Relationship Diagram](#entity-relationship-diagram)
- [Table Structures](#table-structures)
- [Relationships](#relationships)
- [Indexes and Performance](#indexes-and-performance)
- [Data Migration](#data-migration)
- [Backup and Recovery](#backup-and-recovery)

## Database Overview

The LMS application uses a relational database design optimized for educational content management, user tracking, and progress monitoring.

### Database Engine
- **Primary**: MySQL 8.0+ / MariaDB 10.4+
- **Development**: SQLite (supported)
- **Character Set**: UTF8MB4 (full Unicode support)
- **Collation**: utf8mb4_unicode_ci

### Design Principles
- **Normalization**: 3NF compliance for data integrity
- **Performance**: Optimized indexes for common queries
- **Scalability**: Designed for horizontal scaling
- **Flexibility**: Extensible schema for future features

## Entity Relationship Diagram

```
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│    Users    │    │   Courses   │    │   Lessons   │
│             │    │             │    │             │
│ id (PK)     │    │ id (PK)     │    │ id (PK)     │
│ name        │    │ title       │    │ title       │
│ email       │    │ description │    │ content     │
│ password    │    │ price       │    │ content_type│
│ role        │    │ level       │    │ course_id(FK)│
│ created_at  │    │ status      │    │ order       │
│ updated_at  │    │ instructor_id│    │ duration    │
└─────────────┘    │   (FK)      │    │ created_at  │
        │          │ created_at  │    │ updated_at  │
        │          │ updated_at  │    └─────────────┘
        │          └─────────────┘           │
        │                  │                │
        │                  │                │
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│ Enrollments │    │LessonProgress│    │   Files     │
│             │    │             │    │             │
│ id (PK)     │    │ id (PK)     │    │ id (PK)     │
│ user_id(FK) │    │ user_id(FK) │    │ filename    │
│ course_id(FK)│    │ lesson_id(FK)│    │ path        │
│ enrolled_at │    │ completed_at│    │ size        │
│ created_at  │    │ time_spent  │    │ mime_type   │
│ updated_at  │    │ created_at  │    │ course_id(FK)│
└─────────────┘    │ updated_at  │    │ lesson_id(FK)│
                   └─────────────┘    │ created_at  │
                                      │ updated_at  │
                                      └─────────────┘
```

## Table Structures

### Users Table
Stores all user information including students, instructors, and administrators.

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'instructor', 'admin') DEFAULT 'student',
    avatar VARCHAR(255) NULL,
    bio TEXT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_created_at (created_at)
);
```

**Fields Description:**
- `id`: Primary key, auto-incrementing
- `name`: Full name of the user
- `email`: Unique email address for authentication
- `email_verified_at`: Timestamp of email verification
- `password`: Hashed password using bcrypt
- `role`: User role (student/instructor/admin)
- `avatar`: Profile picture file path
- `bio`: User biography/description
- `remember_token`: Token for "remember me" functionality

### Courses Table
Contains course information and metadata.

```sql
CREATE TABLE courses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    short_description TEXT NULL,
    description LONGTEXT NULL,
    thumbnail VARCHAR(255) NULL,
    price DECIMAL(8,2) DEFAULT 0.00,
    level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    is_featured BOOLEAN DEFAULT FALSE,
    duration_hours INT DEFAULT 0,
    language VARCHAR(10) DEFAULT 'en',
    category VARCHAR(100) NULL,
    tags JSON NULL,
    instructor_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (instructor_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_instructor (instructor_id),
    INDEX idx_status_featured (status, is_featured),
    INDEX idx_level (level),
    INDEX idx_category (category),
    INDEX idx_created_at (created_at),
    FULLTEXT idx_search (title, short_description, description)
);
```

**Fields Description:**
- `id`: Primary key, auto-incrementing
- `title`: Course title
- `slug`: URL-friendly course identifier
- `short_description`: Brief course summary
- `description`: Detailed course description
- `thumbnail`: Course image file path
- `price`: Course price (0.00 for free courses)
- `level`: Difficulty level
- `status`: Publication status
- `is_featured`: Featured course flag
- `duration_hours`: Estimated completion time
- `language`: Course language code
- `category`: Course category
- `tags`: JSON array of course tags
- `instructor_id`: Foreign key to users table

### Lessons Table
Stores individual lesson content and metadata.

```sql
CREATE TABLE lessons (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NULL,
    content_type ENUM('text', 'video', 'audio', 'document', 'quiz') NOT NULL,
    content_url VARCHAR(500) NULL,
    duration_minutes INT DEFAULT 0,
    order_index INT DEFAULT 0,
    is_free BOOLEAN DEFAULT FALSE,
    course_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_course_order (course_id, order_index),
    INDEX idx_content_type (content_type),
    INDEX idx_is_free (is_free),
    FULLTEXT idx_content_search (title, content)
);
```

**Fields Description:**
- `id`: Primary key, auto-incrementing
- `title`: Lesson title
- `content`: Lesson text content
- `content_type`: Type of lesson content
- `content_url`: URL for external content (videos, documents)
- `duration_minutes`: Estimated lesson duration
- `order_index`: Lesson order within course
- `is_free`: Free preview lesson flag
- `course_id`: Foreign key to courses table

### Enrollments Table
Tracks student course enrollments.

```sql
CREATE TABLE enrollments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    course_id BIGINT UNSIGNED NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    progress_percentage DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    INDEX idx_user_enrollments (user_id),
    INDEX idx_course_enrollments (course_id),
    INDEX idx_enrolled_at (enrolled_at),
    INDEX idx_progress (progress_percentage)
);
```

**Fields Description:**
- `id`: Primary key, auto-incrementing
- `user_id`: Foreign key to users table
- `course_id`: Foreign key to courses table
- `enrolled_at`: Enrollment timestamp
- `completed_at`: Course completion timestamp
- `progress_percentage`: Overall course progress
- `unique_enrollment`: Prevents duplicate enrollments

### Lesson Progress Table
Tracks individual lesson completion and time spent.

```sql
CREATE TABLE lesson_progress (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    lesson_id BIGINT UNSIGNED NOT NULL,
    completed_at TIMESTAMP NULL,
    time_spent_minutes INT DEFAULT 0,
    last_accessed_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_lesson_progress (user_id, lesson_id),
    INDEX idx_user_progress (user_id),
    INDEX idx_lesson_progress (lesson_id),
    INDEX idx_completed (completed_at),
    INDEX idx_last_accessed (last_accessed_at)
);
```

### Files Table
Manages uploaded files and course materials.

```sql
CREATE TABLE files (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    file_type ENUM('image', 'video', 'audio', 'document', 'other') NOT NULL,
    course_id BIGINT UNSIGNED NULL,
    lesson_id BIGINT UNSIGNED NULL,
    uploaded_by BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_course_files (course_id),
    INDEX idx_lesson_files (lesson_id),
    INDEX idx_file_type (file_type),
    INDEX idx_uploaded_by (uploaded_by)
);
```

## Relationships

### One-to-Many Relationships
1. **Users → Courses**: One instructor can create multiple courses
2. **Courses → Lessons**: One course contains multiple lessons
3. **Users → Enrollments**: One user can enroll in multiple courses
4. **Courses → Enrollments**: One course can have multiple enrolled students
5. **Users → LessonProgress**: One user has progress records for multiple lessons
6. **Lessons → LessonProgress**: One lesson can have progress records from multiple users

### Many-to-Many Relationships
1. **Users ↔ Courses** (through Enrollments): Students can enroll in multiple courses, courses can have multiple students

### Constraints and Rules
- **Cascade Deletes**: Deleting a course removes all associated lessons, enrollments, and progress
- **Unique Constraints**: Prevent duplicate enrollments and progress records
- **Foreign Key Constraints**: Maintain referential integrity
- **Check Constraints**: Ensure valid enum values and positive numbers

## Indexes and Performance

### Primary Indexes
- All tables have auto-incrementing primary keys
- Composite unique indexes prevent duplicate records

### Performance Indexes
```sql
-- Course discovery and filtering
INDEX idx_status_featured ON courses(status, is_featured);
INDEX idx_level ON courses(level);
INDEX idx_category ON courses(category);

-- User and enrollment queries
INDEX idx_user_enrollments ON enrollments(user_id);
INDEX idx_course_enrollments ON enrollments(course_id);

-- Progress tracking
INDEX idx_user_progress ON lesson_progress(user_id);
INDEX idx_completed ON lesson_progress(completed_at);

-- Content organization
INDEX idx_course_order ON lessons(course_id, order_index);
```

### Full-Text Search
```sql
-- Course search functionality
FULLTEXT idx_search ON courses(title, short_description, description);
FULLTEXT idx_content_search ON lessons(title, content);
```

## Data Migration

### Migration Files Location
```
database/migrations/
├── 2014_10_12_000000_create_users_table.php
├── 2024_01_01_000001_create_courses_table.php
├── 2024_01_01_000002_create_lessons_table.php
├── 2024_01_01_000003_create_enrollments_table.php
├── 2024_01_01_000004_create_lesson_progress_table.php
└── 2024_01_01_000005_create_files_table.php
```

### Running Migrations
```bash
# Run all pending migrations
php artisan migrate

# Check migration status
php artisan migrate:status

# Rollback last migration
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset

# Fresh migration with seeding
php artisan migrate:fresh --seed
```

### Database Seeding
```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=CourseSeeder
```

## Backup and Recovery

### Backup Strategies
```bash
# Full database backup
mysqldump -u username -p lms_app > backup_$(date +%Y%m%d_%H%M%S).sql

# Structure only backup
mysqldump -u username -p --no-data lms_app > structure_backup.sql

# Data only backup
mysqldump -u username -p --no-create-info lms_app > data_backup.sql
```

### Recovery Process
```bash
# Restore from backup
mysql -u username -p lms_app < backup_file.sql

# Restore with Laravel
php artisan migrate:fresh
mysql -u username -p lms_app < data_backup.sql
```

### Automated Backup Script
```bash
#!/bin/bash
# backup_script.sh
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/path/to/backups"
DB_NAME="lms_app"
DB_USER="username"

mysqldump -u $DB_USER -p $DB_NAME > $BACKUP_DIR/lms_backup_$DATE.sql
find $BACKUP_DIR -name "lms_backup_*.sql" -mtime +7 -delete
```

## Performance Optimization

### Query Optimization
```sql
-- Efficient enrollment queries
SELECT c.*, e.enrolled_at 
FROM courses c 
JOIN enrollments e ON c.id = e.course_id 
WHERE e.user_id = ? AND c.status = 'published';

-- Progress calculation
SELECT 
    COUNT(*) as total_lessons,
    COUNT(lp.completed_at) as completed_lessons,
    (COUNT(lp.completed_at) / COUNT(*) * 100) as progress_percentage
FROM lessons l
LEFT JOIN lesson_progress lp ON l.id = lp.lesson_id AND lp.user_id = ?
WHERE l.course_id = ?;
```

### Database Configuration
```ini
# MySQL configuration recommendations
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
query_cache_size = 64M
max_connections = 200
```

---

This database schema provides a solid foundation for the LMS application with room for future expansion and optimization.
