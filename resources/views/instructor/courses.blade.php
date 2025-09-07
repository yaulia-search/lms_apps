@extends('layouts.app')

@section('title', 'My Courses - Instructor')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-6 fw-bold">My Courses</h1>
                    <p class="lead text-muted">Manage and track your course content</p>
                </div>
                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Create New Course
                </a>
            </div>
        </div>
    </div>

    @if($courses->count() > 0)
        <div class="row g-4">
            @foreach($courses as $course)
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
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                                @if($course->is_featured)
                                    <span class="badge bg-info">Featured</span>
                                @endif
                            </div>
                            
                            <h5 class="card-title">{{ $course->title }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ Str::limit($course->short_description, 100) }}</p>
                            
                            <div class="mb-3">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <small class="text-muted d-block">Students</small>
                                        <strong>{{ $course->enrollments_count }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Lessons</small>
                                        <strong>{{ $course->lessons_count }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Price</small>
                                        <strong>{{ $course->isFree() ? 'Free' : '$' . $course->price }}</strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary btn-sm flex-fill">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('lessons.create', $course) }}">
                                            <i class="fas fa-plus me-2"></i>Add Lesson
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-chalkboard-teacher fa-4x text-muted mb-3"></i>
            <h3 class="text-muted">No courses created yet</h3>
            <p class="text-muted">Start sharing your knowledge by creating your first course</p>
            <a href="{{ route('courses.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Create Your First Course
            </a>
        </div>
    @endif
</div>
@endsection
