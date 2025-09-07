@extends('layouts.app')

@section('title', 'Student Dashboard - LMS Application')

@section('content')
<div class="container py-5">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-6 fw-bold">Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="lead text-muted">Continue your learning journey</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">{{ $enrollments->count() }}</h3>
                    <p class="text-muted mb-0">Enrolled Courses</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">{{ $enrollments->where('status', 'completed')->count() }}</h3>
                    <p class="text-muted mb-0">Completed</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">{{ $enrollments->where('status', 'active')->count() }}</h3>
                    <p class="text-muted mb-0">In Progress</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-percentage fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">{{ $enrollments->count() > 0 ? number_format($enrollments->avg('progress'), 0) : 0 }}%</h3>
                    <p class="text-muted mb-0">Avg Progress</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- My Courses -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h4 class="card-title mb-0">My Courses</h4>
                </div>
                <div class="card-body">
                    @if($enrollments->count() > 0)
                        <div class="row g-3">
                            @foreach($enrollments as $enrollment)
                                <div class="col-md-6">
                                    <div class="card border">
                                        @if($enrollment->course->thumbnail)
                                            <img src="{{ Storage::url($enrollment->course->thumbnail) }}" class="card-img-top" alt="{{ $enrollment->course->title }}" style="height: 150px; object-fit: cover;">
                                        @else
                                            <div class="bg-primary text-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                                <i class="fas fa-book fa-2x"></i>
                                            </div>
                                        @endif
                                        
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $enrollment->course->title }}</h6>
                                            <p class="card-text small text-muted">
                                                <i class="fas fa-user me-1"></i>{{ $enrollment->course->instructor->name }}
                                            </p>
                                            
                                            <!-- Progress Bar -->
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <small class="text-muted">Progress</small>
                                                    <small class="text-muted">{{ number_format($enrollment->progress, 1) }}%</small>
                                                </div>
                                                <div class="progress progress-bar-custom">
                                                    <div class="progress-bar" style="width: {{ $enrollment->progress }}%"></div>
                                                </div>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-{{ $enrollment->status === 'completed' ? 'success' : 'primary' }}">
                                                    {{ ucfirst($enrollment->status) }}
                                                </span>
                                                <a href="{{ route('courses.learn', $enrollment->course) }}" class="btn btn-sm btn-primary">
                                                    {{ $enrollment->status === 'completed' ? 'Review' : 'Continue' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No courses enrolled yet</h5>
                            <p class="text-muted">Start your learning journey by enrolling in a course</p>
                            <a href="{{ route('courses.index') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Browse Courses
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Featured Courses -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">Featured Courses</h5>
                </div>
                <div class="card-body">
                    @if($featuredCourses->count() > 0)
                        @foreach($featuredCourses as $course)
                            <div class="d-flex mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                                <div class="flex-shrink-0 me-3">
                                    @if($course->thumbnail)
                                        <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->title }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <i class="fas fa-book"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($course->title, 40) }}</h6>
                                    <small class="text-muted d-block">{{ $course->instructor->name }}</small>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="badge bg-{{ $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($course->level) }}
                                        </span>
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">No featured courses available</p>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i>Browse All Courses
                        </a>
                        <a href="{{ route('courses.index') }}?price=free" class="btn btn-outline-success">
                            <i class="fas fa-gift me-2"></i>Free Courses
                        </a>
                        <a href="{{ route('courses.index') }}?level=beginner" class="btn btn-outline-info">
                            <i class="fas fa-seedling me-2"></i>Beginner Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
