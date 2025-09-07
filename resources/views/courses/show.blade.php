@extends('layouts.app')

@section('title', $course->title . ' - LMS Application')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Course Content -->
        <div class="col-lg-8">
            <!-- Course Header -->
            <div class="mb-4">
                @if($course->thumbnail)
                    <img src="{{ Storage::url($course->thumbnail) }}" class="img-fluid rounded mb-3" alt="{{ $course->title }}" style="width: 100%; height: 300px; object-fit: cover;">
                @else
                    <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded mb-3" style="height: 300px;">
                        <i class="fas fa-book fa-4x"></i>
                    </div>
                @endif
                
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-{{ $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') }} fs-6">
                        {{ ucfirst($course->level) }}
                    </span>
                    @if($course->is_featured)
                        <span class="badge bg-info fs-6">Featured</span>
                    @endif
                    <span class="badge bg-secondary fs-6">{{ $course->status }}</span>
                </div>
                
                <h1 class="display-5 fw-bold mb-3">{{ $course->title }}</h1>
                <p class="lead text-muted mb-4">{{ $course->short_description }}</p>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user text-primary me-2"></i>
                            <span><strong>Instructor:</strong> {{ $course->instructor->name }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-clock text-primary me-2"></i>
                            <span><strong>Duration:</strong> {{ $course->duration_hours }} hours</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-users text-primary me-2"></i>
                            <span><strong>Students:</strong> {{ $course->enrolled_students_count }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-book-open text-primary me-2"></i>
                            <span><strong>Lessons:</strong> {{ $course->total_lessons }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Description -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h3 class="card-title">About This Course</h3>
                    <div class="card-text">
                        {!! nl2br(e($course->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Course Curriculum -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4">Course Curriculum</h3>
                    
                    @if($course->lessons->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($course->lessons as $index => $lesson)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary rounded-pill me-3">{{ $index + 1 }}</span>
                                        <div>
                                            <h6 class="mb-1">{{ $lesson->title }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>{{ $lesson->duration_minutes }} minutes
                                                @if($lesson->content_type !== 'text')
                                                    <i class="fas fa-{{ $lesson->content_type === 'video' ? 'play' : ($lesson->content_type === 'audio' ? 'volume-up' : 'file') }} ms-2 me-1"></i>{{ ucfirst($lesson->content_type) }}
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center">
                                        @if($lesson->is_free)
                                            <span class="badge bg-success me-2">Free</span>
                                        @endif
                                        
                                        @if($isEnrolled || $lesson->is_free)
                                            <a href="{{ route('lessons.show', [$course, $lesson]) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-play me-1"></i>Start
                                            </a>
                                        @else
                                            <i class="fas fa-lock text-muted"></i>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No lessons available yet. Check back later!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body text-center">
                    <!-- Price -->
                    <div class="mb-4">
                        <h2 class="text-primary mb-0">
                            @if($course->isFree())
                                Free
                            @else
                                ${{ $course->price }}
                            @endif
                        </h2>
                        @if(!$course->isFree())
                            <small class="text-muted">One-time payment</small>
                        @endif
                    </div>

                    <!-- Enrollment Status -->
                    @auth
                        @if($isEnrolled)
                            <div class="alert alert-success mb-3">
                                <i class="fas fa-check-circle me-2"></i>You are enrolled in this course
                            </div>
                            
                            @if($enrollment->progress > 0)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <small>Progress</small>
                                        <small>{{ number_format($enrollment->progress, 1) }}%</small>
                                    </div>
                                    <div class="progress progress-bar-custom">
                                        <div class="progress-bar" style="width: {{ $enrollment->progress }}%"></div>
                                    </div>
                                </div>
                            @endif
                            
                            <a href="{{ route('courses.learn', $course) }}" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="fas fa-play me-2"></i>Continue Learning
                            </a>
                        @else
                            <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                                    <i class="fas fa-plus me-2"></i>Enroll Now
                                </button>
                            </form>
                        @endif
                    @else
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>Please login to enroll
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Enroll
                        </a>
                    @endauth

                    <!-- Course Features -->
                    <div class="text-start">
                        <h6 class="fw-bold mb-3">This course includes:</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-video text-primary me-2"></i>
                                {{ $course->lessons->where('content_type', 'video')->count() }} Video lessons
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-file-alt text-primary me-2"></i>
                                {{ $course->lessons->where('content_type', 'document')->count() }} Documents
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-infinity text-primary me-2"></i>
                                Lifetime access
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-mobile-alt text-primary me-2"></i>
                                Access on mobile and desktop
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-certificate text-primary me-2"></i>
                                Certificate of completion
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Instructor Info -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="card-title">About the Instructor</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $course->instructor->name }}</h6>
                            <small class="text-muted">Course Instructor</small>
                        </div>
                    </div>
                    
                    @if($course->instructor->bio)
                        <p class="card-text small text-muted">{{ $course->instructor->bio }}</p>
                    @endif
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h6 class="mb-0">{{ $course->instructor->taughtCourses->count() }}</h6>
                                <small class="text-muted">Courses</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="mb-0">{{ $course->instructor->taughtCourses->sum('enrolled_students_count') }}</h6>
                            <small class="text-muted">Students</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
