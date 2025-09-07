# API Documentation - LMS Application

## Table of Contents
- [API Overview](#api-overview)
- [Authentication](#authentication)
- [Endpoints](#endpoints)
- [Request/Response Format](#requestresponse-format)
- [Error Handling](#error-handling)
- [Rate Limiting](#rate-limiting)
- [Examples](#examples)

## API Overview

The LMS Application provides a RESTful API for integration with mobile applications, third-party services, and custom frontends.

### Base URL
```
Production: https://your-domain.com/api/v1
Development: http://localhost:8000/api/v1
```

### Content Type
All API requests should use `application/json` content type.

### API Versioning
The API uses URL versioning with the format `/api/v1/`

## Authentication

### API Token Authentication
The API uses Laravel Sanctum for token-based authentication.

#### Obtaining a Token
```http
POST /api/v1/auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "user@example.com",
            "role": "student"
        },
        "token": "1|abc123def456ghi789..."
    },
    "message": "Login successful"
}
```

#### Using the Token
Include the token in the Authorization header:
```http
Authorization: Bearer 1|abc123def456ghi789...
```

#### Logout
```http
POST /api/v1/auth/logout
Authorization: Bearer {token}
```

## Endpoints

### Authentication Endpoints

#### Register User
```http
POST /api/v1/auth/register
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "student"
}
```

#### Login
```http
POST /api/v1/auth/login
```

#### Logout
```http
POST /api/v1/auth/logout
```

#### Get Current User
```http
GET /api/v1/auth/user
```

### Course Endpoints

#### List Courses
```http
GET /api/v1/courses
```

**Query Parameters:**
- `page` (int): Page number for pagination
- `per_page` (int): Items per page (max 50)
- `level` (string): Filter by difficulty level
- `featured` (boolean): Show only featured courses
- `search` (string): Search in title and description
- `category` (string): Filter by category

**Response:**
```json
{
    "success": true,
    "data": {
        "courses": [
            {
                "id": 1,
                "title": "Laravel Fundamentals",
                "slug": "laravel-fundamentals",
                "short_description": "Learn Laravel basics",
                "thumbnail": "/storage/thumbnails/course1.jpg",
                "price": 99.99,
                "level": "beginner",
                "is_featured": true,
                "duration_hours": 10,
                "instructor": {
                    "id": 2,
                    "name": "John Instructor"
                },
                "enrollments_count": 150,
                "lessons_count": 12
            }
        ],
        "pagination": {
            "current_page": 1,
            "total_pages": 5,
            "total_items": 50,
            "per_page": 10
        }
    }
}
```

#### Get Course Details
```http
GET /api/v1/courses/{id}
```

#### Create Course (Instructor/Admin only)
```http
POST /api/v1/courses
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "title": "New Course Title",
    "short_description": "Brief description",
    "description": "Detailed course description",
    "price": 99.99,
    "level": "beginner",
    "category": "web-development",
    "tags": ["php", "laravel", "web"],
    "is_featured": false
}
```

#### Update Course
```http
PUT /api/v1/courses/{id}
Authorization: Bearer {token}
```

#### Delete Course
```http
DELETE /api/v1/courses/{id}
Authorization: Bearer {token}
```

### Lesson Endpoints

#### Get Course Lessons
```http
GET /api/v1/courses/{courseId}/lessons
Authorization: Bearer {token}
```

#### Get Lesson Details
```http
GET /api/v1/lessons/{id}
Authorization: Bearer {token}
```

#### Create Lesson
```http
POST /api/v1/courses/{courseId}/lessons
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "title": "Lesson Title",
    "content": "Lesson content here",
    "content_type": "text",
    "content_url": "https://youtube.com/watch?v=...",
    "duration_minutes": 30,
    "order_index": 1,
    "is_free": false
}
```

#### Update Lesson
```http
PUT /api/v1/lessons/{id}
Authorization: Bearer {token}
```

#### Delete Lesson
```http
DELETE /api/v1/lessons/{id}
Authorization: Bearer {token}
```

### Enrollment Endpoints

#### Enroll in Course
```http
POST /api/v1/courses/{courseId}/enroll
Authorization: Bearer {token}
```

#### Get User Enrollments
```http
GET /api/v1/enrollments
Authorization: Bearer {token}
```

#### Get Enrollment Details
```http
GET /api/v1/enrollments/{id}
Authorization: Bearer {token}
```

### Progress Endpoints

#### Mark Lesson as Complete
```http
POST /api/v1/lessons/{lessonId}/complete
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "time_spent_minutes": 25
}
```

#### Get Course Progress
```http
GET /api/v1/courses/{courseId}/progress
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "course_id": 1,
        "progress_percentage": 75.5,
        "completed_lessons": 9,
        "total_lessons": 12,
        "time_spent_minutes": 450,
        "last_accessed_at": "2024-01-15T10:30:00Z",
        "lessons_progress": [
            {
                "lesson_id": 1,
                "title": "Introduction",
                "completed_at": "2024-01-10T14:20:00Z",
                "time_spent_minutes": 30
            }
        ]
    }
}
```

#### Get User Progress Summary
```http
GET /api/v1/progress/summary
Authorization: Bearer {token}
```

### File Upload Endpoints

#### Upload Course Thumbnail
```http
POST /api/v1/courses/{courseId}/thumbnail
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Form Data:**
- `thumbnail`: Image file (JPEG, PNG, max 2MB)

#### Upload Lesson Content
```http
POST /api/v1/lessons/{lessonId}/upload
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Form Data:**
- `file`: Content file (video, audio, document)

### User Management Endpoints (Admin only)

#### List Users
```http
GET /api/v1/admin/users
Authorization: Bearer {token}
```

#### Get User Details
```http
GET /api/v1/admin/users/{id}
Authorization: Bearer {token}
```

#### Update User Role
```http
PUT /api/v1/admin/users/{id}/role
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "role": "instructor"
}
```

## Request/Response Format

### Standard Response Structure
```json
{
    "success": true,
    "data": {
        // Response data here
    },
    "message": "Operation successful",
    "meta": {
        // Additional metadata (pagination, etc.)
    }
}
```

### Error Response Structure
```json
{
    "success": false,
    "error": {
        "code": "VALIDATION_ERROR",
        "message": "The given data was invalid.",
        "details": {
            "email": ["The email field is required."],
            "password": ["The password must be at least 8 characters."]
        }
    }
}
```

## Error Handling

### HTTP Status Codes
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `429` - Too Many Requests
- `500` - Internal Server Error

### Error Codes
- `VALIDATION_ERROR` - Input validation failed
- `AUTHENTICATION_REQUIRED` - Valid token required
- `INSUFFICIENT_PERMISSIONS` - User lacks required permissions
- `RESOURCE_NOT_FOUND` - Requested resource doesn't exist
- `ENROLLMENT_REQUIRED` - Course enrollment required
- `COURSE_ALREADY_ENROLLED` - User already enrolled in course
- `FILE_UPLOAD_ERROR` - File upload failed
- `RATE_LIMIT_EXCEEDED` - Too many requests

## Rate Limiting

### Default Limits
- **Authentication endpoints**: 5 requests per minute
- **General API**: 60 requests per minute
- **File uploads**: 10 requests per minute

### Rate Limit Headers
```http
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640995200
```

### Exceeding Limits
When rate limit is exceeded, the API returns:
```json
{
    "success": false,
    "error": {
        "code": "RATE_LIMIT_EXCEEDED",
        "message": "Too many requests. Please try again later.",
        "retry_after": 60
    }
}
```

## Examples

### Complete Course Enrollment Flow

#### 1. User Registration
```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Student",
    "email": "jane@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "student"
  }'
```

#### 2. Login and Get Token
```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "jane@example.com",
    "password": "password123"
  }'
```

#### 3. Browse Courses
```bash
curl -X GET "http://localhost:8000/api/v1/courses?featured=true&level=beginner" \
  -H "Authorization: Bearer {token}"
```

#### 4. Get Course Details
```bash
curl -X GET http://localhost:8000/api/v1/courses/1 \
  -H "Authorization: Bearer {token}"
```

#### 5. Enroll in Course
```bash
curl -X POST http://localhost:8000/api/v1/courses/1/enroll \
  -H "Authorization: Bearer {token}"
```

#### 6. Get Course Lessons
```bash
curl -X GET http://localhost:8000/api/v1/courses/1/lessons \
  -H "Authorization: Bearer {token}"
```

#### 7. Mark Lesson Complete
```bash
curl -X POST http://localhost:8000/api/v1/lessons/1/complete \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"time_spent_minutes": 30}'
```

#### 8. Check Progress
```bash
curl -X GET http://localhost:8000/api/v1/courses/1/progress \
  -H "Authorization: Bearer {token}"
```

### Instructor Course Creation

#### 1. Create Course
```bash
curl -X POST http://localhost:8000/api/v1/courses \
  -H "Authorization: Bearer {instructor_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Advanced Laravel Techniques",
    "short_description": "Master advanced Laravel concepts",
    "description": "Comprehensive course covering advanced Laravel features...",
    "price": 149.99,
    "level": "advanced",
    "category": "web-development",
    "tags": ["laravel", "php", "advanced"]
  }'
```

#### 2. Upload Thumbnail
```bash
curl -X POST http://localhost:8000/api/v1/courses/2/thumbnail \
  -H "Authorization: Bearer {instructor_token}" \
  -F "thumbnail=@course-thumbnail.jpg"
```

#### 3. Add Lessons
```bash
curl -X POST http://localhost:8000/api/v1/courses/2/lessons \
  -H "Authorization: Bearer {instructor_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Advanced Eloquent Relationships",
    "content": "In this lesson, we will explore...",
    "content_type": "video",
    "content_url": "https://youtube.com/watch?v=example",
    "duration_minutes": 45,
    "order_index": 1
  }'
```

## SDK and Client Libraries

### JavaScript/Node.js Example
```javascript
class LMSClient {
    constructor(baseUrl, token = null) {
        this.baseUrl = baseUrl;
        this.token = token;
    }

    async request(method, endpoint, data = null) {
        const headers = {
            'Content-Type': 'application/json',
        };

        if (this.token) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method,
            headers,
            body: data ? JSON.stringify(data) : null,
        });

        return await response.json();
    }

    async login(email, password) {
        const response = await this.request('POST', '/auth/login', {
            email,
            password
        });
        
        if (response.success) {
            this.token = response.data.token;
        }
        
        return response;
    }

    async getCourses(params = {}) {
        const query = new URLSearchParams(params).toString();
        return await this.request('GET', `/courses?${query}`);
    }

    async enrollInCourse(courseId) {
        return await this.request('POST', `/courses/${courseId}/enroll`);
    }
}

// Usage
const client = new LMSClient('http://localhost:8000/api/v1');
await client.login('user@example.com', 'password');
const courses = await client.getCourses({ featured: true });
```

---

This API documentation provides comprehensive coverage of all available endpoints and their usage patterns for integrating with the LMS application.
