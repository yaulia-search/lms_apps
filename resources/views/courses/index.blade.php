@extends('layouts.app')

@section('title', 'All Courses - LMS Application')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="display-5 fw-bold text-center mb-3">Explore Our Courses</h1>
            <p class="lead text-center text-muted">Discover courses that match your interests and career goals</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('courses.index') }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Search Courses</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="{{ request('search') }}" placeholder="Enter course title...">
                            </div>
                            <div class="col-md-3">
                                <label for="level" class="form-label">Level</label>
                                <select class="form-select" id="level" name="level">
                                    <option value="">All Levels</option>
                                    <option value="beginner" {{ request('level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                                    <option value="intermediate" {{ request('level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                    <option value="advanced" {{ request('level') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="price" class="form-label">Price</label>
                                <select class="form-select" id="price" name="price">
                                    <option value="">All Prices</option>
                                    <option value="free" {{ request('price') == 'free' ? 'selected' : '' }}>Free</option>
                                    <option value="paid" {{ request('price') == 'paid' ? 'selected' : '' }}>Paid</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="row g-4">
        @forelse($courses as $course)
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
                            <span class="badge bg-{{ $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') }}">
                                {{ ucfirst($course->level) }}
                            </span>
                            @if($course->is_featured)
                                <span class="badge bg-info">Featured</span>
                            @endif
                        </div>
                        
                        <h5 class="card-title">{{ $course->title }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($course->short_description, 100) }}</p>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block">
                                <i class="fas fa-user me-1"></i>{{ $course->instructor->name }}
                            </small>
                            <small class="text-muted d-block">
                                <i class="fas fa-clock me-1"></i>{{ $course->duration_hours }} hours
                            </small>
                            <small class="text-muted d-block">
                                <i class="fas fa-users me-1"></i>{{ $course->enrolled_students_count }} students
                            </small>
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
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search fa-4x text-muted mb-3"></i>
                    <h3 class="text-muted">No courses found</h3>
                    <p class="text-muted">Try adjusting your search criteria or browse all available courses.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary">View All Courses</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($courses->hasPages())
        <div class="row mt-5">
            <div class="col-12 d-flex justify-content-center">
                {{ $courses->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
