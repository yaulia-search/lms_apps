# Development Guide - LMS Application

## Table of Contents
- [Development Environment Setup](#development-environment-setup)
- [Project Structure](#project-structure)
- [Coding Standards](#coding-standards)
- [Testing](#testing)
- [Deployment](#deployment)
- [Contributing](#contributing)

## Development Environment Setup

### Prerequisites
- PHP 8.1+
- Composer 2.0+
- Node.js 16+
- MySQL 8.0+ or MariaDB 10.4+
- Git

### Local Development Setup

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd lms-app
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Start Development Servers**
   ```bash
   # Laravel server
   php artisan serve
   
   # Asset compilation (separate terminal)
   npm run dev
   ```

### Development Tools

#### Recommended IDE Extensions
- **VS Code**: PHP Intelephense, Laravel Extension Pack
- **PHPStorm**: Laravel Plugin, Blade Template Support

#### Code Quality Tools
```bash
# Install development tools
composer require --dev phpunit/phpunit
composer require --dev laravel/pint
composer require --dev nunomaduro/larastan

# Run code formatting
./vendor/bin/pint

# Run static analysis
./vendor/bin/phpstan analyse
```

## Project Structure

### Laravel Directory Structure
```
lms-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── CourseController.php
│   │   │   ├── LessonController.php
│   │   │   └── DashboardController.php
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php
│   │   │   └── CourseAccessMiddleware.php
│   │   └── Requests/
│   │       ├── CourseRequest.php
│   │       └── LessonRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Course.php
│   │   ├── Lesson.php
│   │   ├── Enrollment.php
│   │   └── LessonProgress.php
│   ├── Policies/
│   │   ├── CoursePolicy.php
│   │   └── LessonPolicy.php
│   └── Services/
│       ├── CourseService.php
│       └── ProgressService.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── courses/
│   │   ├── lessons/
│   │   └── dashboard/
│   ├── js/
│   └── css/
├── routes/
│   ├── web.php
│   └── api.php
├── tests/
│   ├── Feature/
│   └── Unit/
└── demo-views/ (Standalone demo)
```

### Key Components

#### Models
- **User**: Authentication and role management
- **Course**: Course information and relationships
- **Lesson**: Individual lesson content
- **Enrollment**: Student-course relationships
- **LessonProgress**: Progress tracking

#### Controllers
- **AuthController**: Authentication logic
- **CourseController**: Course CRUD operations
- **LessonController**: Lesson management
- **DashboardController**: Dashboard views

#### Policies
- **CoursePolicy**: Course access authorization
- **LessonPolicy**: Lesson access control

## Coding Standards

### PHP Standards (PSR-12)
```php
<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::query()
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->paginate(12);

        return view('courses.index', compact('courses'));
    }
}
```

### Blade Templates
```blade
@extends('layouts.app')

@section('title', 'Course List')

@section('content')
<div class="container">
    <h1>Courses</h1>
    
    @forelse($courses as $course)
        <div class="course-card">
            <h3>{{ $course->title }}</h3>
            <p>{{ $course->short_description }}</p>
        </div>
    @empty
        <p>No courses available.</p>
    @endforelse
</div>
@endsection
```

### JavaScript (ES6+)
```javascript
class CourseManager {
    constructor() {
        this.initializeEventListeners();
    }

    initializeEventListeners() {
        document.addEventListener('DOMContentLoaded', () => {
            this.bindEnrollmentButtons();
        });
    }

    async enrollInCourse(courseId) {
        try {
            const response = await fetch(`/api/courses/${courseId}/enroll`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const result = await response.json();
            this.handleEnrollmentResponse(result);
        } catch (error) {
            console.error('Enrollment failed:', error);
        }
    }
}
```

### Database Migrations
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 8, 2)->default(0);
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])
                  ->default('beginner');
            $table->enum('status', ['draft', 'published', 'archived'])
                  ->default('draft');
            $table->foreignId('instructor_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->timestamps();

            $table->index(['status', 'is_featured']);
            $table->fullText(['title', 'short_description', 'description']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('courses');
    }
};
```

## Testing

### Test Structure
```
tests/
├── Feature/
│   ├── AuthTest.php
│   ├── CourseTest.php
│   ├── EnrollmentTest.php
│   └── LessonProgressTest.php
├── Unit/
│   ├── Models/
│   │   ├── UserTest.php
│   │   └── CourseTest.php
│   └── Services/
│       └── ProgressServiceTest.php
└── TestCase.php
```

### Feature Tests Example
```php
<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_course_list()
    {
        $courses = Course::factory(3)->create(['status' => 'published']);

        $response = $this->get('/courses');

        $response->assertStatus(200);
        $response->assertViewHas('courses');
        $response->assertSee($courses->first()->title);
    }

    public function test_instructor_can_create_course()
    {
        $instructor = User::factory()->create(['role' => 'instructor']);

        $courseData = [
            'title' => 'Test Course',
            'short_description' => 'A test course',
            'description' => 'Detailed description',
            'price' => 99.99,
            'level' => 'beginner'
        ];

        $response = $this->actingAs($instructor)
                         ->post('/courses', $courseData);

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', ['title' => 'Test Course']);
    }
}
```

### Unit Tests Example
```php
<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_enroll_in_course()
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $user->enrollInCourse($course);

        $this->assertTrue($user->isEnrolledIn($course));
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user->id,
            'course_id' => $course->id
        ]);
    }
}
```

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/CourseTest.php

# Run with coverage
php artisan test --coverage

# Run tests in parallel
php artisan test --parallel
```

## Deployment

### Production Environment

#### Server Requirements
- PHP 8.1+ with required extensions
- Nginx or Apache web server
- MySQL 8.0+ or MariaDB 10.4+
- Redis (for caching and sessions)
- SSL certificate

#### Deployment Steps
1. **Server Setup**
   ```bash
   # Update system
   sudo apt update && sudo apt upgrade -y
   
   # Install PHP and extensions
   sudo apt install php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip
   
   # Install Composer
   curl -sS https://getcomposer.org/installer | php
   sudo mv composer.phar /usr/local/bin/composer
   ```

2. **Application Deployment**
   ```bash
   # Clone repository
   git clone <repository-url> /var/www/lms-app
   cd /var/www/lms-app
   
   # Install dependencies
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   
   # Set permissions
   sudo chown -R www-data:www-data /var/www/lms-app
   sudo chmod -R 755 /var/www/lms-app/storage
   sudo chmod -R 755 /var/www/lms-app/bootstrap/cache
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   
   # Configure database and other settings in .env
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/lms-app/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### CI/CD Pipeline

#### GitHub Actions Example
```yaml
name: Deploy LMS Application

on:
  push:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.1'
        
    - name: Install dependencies
      run: composer install
      
    - name: Run tests
      run: php artisan test

  deploy:
    needs: test
    runs-on: ubuntu-latest
    steps:
    - name: Deploy to server
      uses: appleboy/ssh-action@v0.1.5
      with:
        host: ${{ secrets.HOST }}
        username: ${{ secrets.USERNAME }}
        key: ${{ secrets.KEY }}
        script: |
          cd /var/www/lms-app
          git pull origin main
          composer install --no-dev --optimize-autoloader
          php artisan migrate --force
          php artisan config:cache
          php artisan route:cache
          php artisan view:cache
```

## Contributing

### Development Workflow

1. **Fork Repository**
   ```bash
   git clone <your-fork-url>
   cd lms-app
   git remote add upstream <original-repo-url>
   ```

2. **Create Feature Branch**
   ```bash
   git checkout -b feature/new-feature-name
   ```

3. **Make Changes**
   - Follow coding standards
   - Write tests for new features
   - Update documentation

4. **Test Changes**
   ```bash
   php artisan test
   ./vendor/bin/pint
   ./vendor/bin/phpstan analyse
   ```

5. **Commit and Push**
   ```bash
   git add .
   git commit -m "Add new feature: description"
   git push origin feature/new-feature-name
   ```

6. **Create Pull Request**
   - Provide clear description
   - Reference related issues
   - Ensure CI passes

### Code Review Process

1. **Review Checklist**
   - [ ] Code follows PSR-12 standards
   - [ ] Tests are included and passing
   - [ ] Documentation is updated
   - [ ] No security vulnerabilities
   - [ ] Performance considerations addressed

2. **Review Guidelines**
   - Be constructive and respectful
   - Focus on code quality and maintainability
   - Suggest improvements with examples
   - Approve when requirements are met

### Release Process

1. **Version Numbering**
   - Follow Semantic Versioning (SemVer)
   - Major.Minor.Patch (e.g., 1.2.3)

2. **Release Steps**
   ```bash
   # Update version in composer.json
   # Update CHANGELOG.md
   # Create release tag
   git tag -a v1.2.3 -m "Release version 1.2.3"
   git push origin v1.2.3
   ```

3. **Release Notes**
   - List new features
   - Document breaking changes
   - Include upgrade instructions
   - Acknowledge contributors

---

This development guide provides the foundation for contributing to and maintaining the LMS application codebase.
