# Learning Management System (LMS) Application

A comprehensive Learning Management System built with Laravel, featuring user authentication, course management, and a complete content management system.

## Features

### 🎓 Core LMS Features
- **User Authentication**: Login, registration, and role-based access control
- **Multi-Role System**: Admin, Instructor, and Student roles
- **Course Management**: Create, edit, and manage courses with rich content
- **Lesson System**: Support for text, video, audio, document, and quiz content
- **Progress Tracking**: Track student progress and completion rates
- **Enrollment System**: Easy course enrollment and management

### 📚 Content Management
- **Rich Course Creation**: Add thumbnails, descriptions, pricing, and difficulty levels
- **Flexible Lesson Types**: Support for multiple content types
- **File Upload**: Upload course materials and media files
- **Video Integration**: YouTube and direct video URL support
- **Progress Analytics**: Detailed progress tracking and analytics

### 👥 User Roles & Permissions
- **Students**: Browse courses, enroll, track progress, complete lessons
- **Instructors**: Create and manage courses, add lessons, track student progress
- **Admins**: Full system management, user oversight, course moderation

### 🎨 Modern UI/UX
- **Bootstrap 5**: Modern, responsive design
- **Interactive Dashboard**: Role-specific dashboards with analytics
- **Progress Visualization**: Visual progress bars and completion tracking
- **Mobile Responsive**: Works seamlessly on all devices

## Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/MariaDB
- Node.js & NPM (for asset compilation)

### Installation Steps

1. **Install Dependencies**
   ```bash
   cd lms-app
   composer install
   npm install
   ```

2. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup**
   - Create a MySQL database named `lms_app`
   - Update `.env` file with your database credentials:
   ```
   DB_DATABASE=lms_app
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Create Storage Link**
   ```bash
   php artisan storage:link
   ```

6. **Compile Assets**
   ```bash
   npm run build
   ```

7. **Start Development Server**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` to access the application.

## Default User Accounts

After running migrations, you can create admin and test accounts:

```bash
php artisan tinker
```

```php
// Create Admin User
\App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@lms.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);

// Create Instructor
\App\Models\User::create([
    'name' => 'John Instructor',
    'email' => 'instructor@lms.com',
    'password' => bcrypt('password'),
    'role' => 'instructor'
]);

// Create Student
\App\Models\User::create([
    'name' => 'Jane Student',
    'email' => 'student@lms.com',
    'password' => bcrypt('password'),
    'role' => 'student'
]);
```

## Application Structure

### Models & Relationships
- **User**: Manages authentication and user roles
- **Course**: Course information and metadata
- **Lesson**: Individual lesson content and materials
- **Enrollment**: Student course enrollments
- **LessonProgress**: Tracks lesson completion and time spent

### Key Controllers
- **AuthController**: Handles authentication (login, register, logout)
- **CourseController**: Course CRUD operations and enrollment
- **LessonController**: Lesson management and progress tracking
- **DashboardController**: Role-specific dashboard views

### Routes Structure
- `/` - Public homepage
- `/courses` - Course catalog
- `/login` & `/register` - Authentication
- `/dashboard` - Role-specific dashboards
- `/instructor/*` - Instructor-only routes
- `/admin/*` - Admin-only routes

## Usage Guide

### For Students
1. Register as a student
2. Browse available courses
3. Enroll in courses (free or paid)
4. Access course content and lessons
5. Track your progress
6. Complete lessons and earn certificates

### For Instructors
1. Register as an instructor
2. Create new courses with rich content
3. Add lessons with various content types
4. Upload course materials
5. Track student enrollment and progress
6. Manage course settings and pricing

### For Administrators
1. Access admin dashboard
2. Manage all users and courses
3. Monitor system statistics
4. Moderate content and users
5. Configure system settings

## File Upload Support

The system supports various file types for course materials:
- **Videos**: MP4, AVI, MOV (max 50MB)
- **Audio**: MP3 (max 50MB)
- **Documents**: PDF, DOC, DOCX (max 50MB)
- **Images**: JPEG, PNG, JPG, GIF (max 2MB for thumbnails)

## Security Features

- **Role-based Access Control**: Proper authorization for different user types
- **CSRF Protection**: Built-in Laravel CSRF protection
- **Input Validation**: Comprehensive form validation
- **File Upload Security**: Restricted file types and sizes
- **Authentication**: Secure login with remember me functionality

## Customization

### Adding New Content Types
1. Update the `content_type` enum in the lessons migration
2. Modify the `LessonController` to handle the new type
3. Update the lesson creation and display views
4. Add appropriate validation rules

### Styling Customization
- Modify `/resources/views/layouts/app.blade.php` for global styles
- Update Bootstrap variables in your CSS
- Customize individual view templates as needed

## Troubleshooting

### Common Issues

1. **Storage Link Error**
   ```bash
   php artisan storage:link
   ```

2. **Permission Issues**
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

3. **Database Connection**
   - Verify database credentials in `.env`
   - Ensure MySQL service is running

4. **File Upload Issues**
   - Check `upload_max_filesize` and `post_max_size` in php.ini
   - Verify storage directory permissions

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review the code comments for implementation details

---

**Built with ❤️ using Laravel Framework**
