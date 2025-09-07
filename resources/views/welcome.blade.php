@extends('layouts.app')

@section('title', 'Welcome to LMS Application')

@section('content')
<!-- Hero Section -->
<div class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Learn Without yayan</h1>
                <p class="lead mb-4">Discover thousands of courses, build new skills, and advance your career with our comprehensive Learning Management System.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('courses.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-book me-2"></i>Browse Courses
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Get Started
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-graduation-cap" style="font-size: 12rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold mb-3">Why Choose Our LMS?</h2>
                <p class="lead text-muted">Everything you need for effective online learning</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-play-circle fa-2x"></i>
                        </div>
                        <h5 class="card-title">Interactive Content</h5>
                        <p class="card-text text-muted">Engage with videos, documents, quizzes, and interactive lessons designed for effective learning.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                        <h5 class="card-title">Progress Tracking</h5>
                        <p class="card-text text-muted">Monitor your learning progress with detailed analytics and completion tracking.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h5 class="card-title">Expert Instructors</h5>
                        <p class="card-text text-muted">Learn from industry experts and experienced educators who are passionate about teaching.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Courses Section -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="display-6 fw-bold mb-3">Featured Courses</h2>
                <p class="lead text-muted">Start your learning journey with our most popular courses</p>
            </div>
        </div>
        
        <div class="row g-4">
            @php
                $featuredCourses = \App\Models\Course::with('instructor')
                    ->where('status', 'published')
                    ->where('is_featured', true)
                    ->limit(3)
                    ->get();
            @endphp
            
            @forelse($featuredCourses as $course)
                <div class="col-lg-4 col-md-6">
                    <div class="card course-card h-100 border-0 shadow-sm">
                        @if($course->thumbnail)
                            <img src="{{ Storage::url($course->thumbnail) }}" class="card-img-top" alt="{{ $course->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-primary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-book fa-3x"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $course->title }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ Str::limit($course->short_description, 100) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>{{ $course->instructor->name }}
                                </small>
                                <span class="badge bg-{{ $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($course->level) }}
                                </span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0 text-primary">
                                    @if($course->isFree())
                                        Free
                                    @else
                                        ${{ $course->price }}
                                    @endif
                                </span>
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-primary">
                                    View Course
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No featured courses available at the moment.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse All Courses</a>
                </div>
            @endforelse
        </div>
        
        @if($featuredCourses->count() > 0)
            <div class="text-center mt-4">
                <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-lg">
                    View All Courses <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Stats Section -->
<div class="py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h3 class="display-4 fw-bold text-primary">{{ \App\Models\Course::where('status', 'published')->count() }}</h3>
                    <p class="text-muted mb-0">Active Courses</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h3 class="display-4 fw-bold text-success">{{ \App\Models\User::where('role', 'student')->count() }}</h3>
                    <p class="text-muted mb-0">Students</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h3 class="display-4 fw-bold text-info">{{ \App\Models\User::where('role', 'instructor')->count() }}</h3>
                    <p class="text-muted mb-0">Instructors</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <h3 class="display-4 fw-bold text-warning">{{ \App\Models\Enrollment::count() }}</h3>
                    <p class="text-muted mb-0">Enrollments</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
@guest
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h2 class="display-6 fw-bold mb-3">Ready to Start Learning?</h2>
        <p class="lead mb-4">Join thousands of students and instructors in our learning community</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                <i class="fas fa-user-plus me-2"></i>Sign Up as Student
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-chalkboard-teacher me-2"></i>Become an Instructor
            </a>
        </div>
    </div>
</div>
@endguest
@endsection
