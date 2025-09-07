@extends('layouts.app')

@section('title', 'Learn - ' . $course->title)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Course Progress Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>{{ $course->title }}
                    </h6>
                </div>
                
                <!-- Progress Overview -->
                <div class="card-body border-bottom">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">Your Progress</small>
                        <small class="fw-bold">{{ number_format($enrollment->progress, 1) }}%</small>
                    </div>
                    <div class="progress progress-bar-custom mb-3">
                        <div class="progress-bar" style="width: {{ $enrollment->progress }}%"></div>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h6 class="mb-0">{{ $course->lessons->where('status', 'published')->count() }}</h6>
                                <small class="text-muted">Lessons</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="mb-0">{{ Auth::user()->lessonProgress()->whereIn('lesson_id', $course->lessons->pluck('id'))->where('is_completed', true)->count() }}</h6>
                            <small class="text-muted">Completed</small>
                        </div>
                    </div>
                </div>
                
                <!-- Lesson List -->
                <div class="list-group list-group-flush">
                    @foreach($course->lessons as $lesson)
                        @php
                            $isCompleted = $lesson->isCompletedBy(Auth::user());
                        @endphp
                        <a href="{{ route('lessons.show', [$course, $lesson]) }}" 
                           class="list-group-item list-group-item-action lesson-item {{ $isCompleted ? 'completed' : '' }}">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light text-dark rounded-pill me-2">{{ $lesson->order }}</span>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($lesson->title, 25) }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>{{ $lesson->duration_minutes }}min
                                        @if($lesson->content_type !== 'text')
                                            <i class="fas fa-{{ $lesson->content_type === 'video' ? 'play' : ($lesson->content_type === 'audio' ? 'volume-up' : 'file') }} ms-2"></i>
                                        @endif
                                    </small>
                                </div>
                                @if($isCompleted)
                                    <i class="fas fa-check-circle text-success"></i>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="text-center">
                        @if($course->thumbnail)
                            <img src="{{ Storage::url($course->thumbnail) }}" class="img-fluid rounded mb-4" alt="{{ $course->title }}" style="max-height: 300px;">
                        @else
                            <div class="bg-primary text-white rounded d-inline-flex align-items-center justify-content-center mb-4" style="width: 200px; height: 200px;">
                                <i class="fas fa-graduation-cap fa-4x"></i>
                            </div>
                        @endif
                        
                        <h1 class="display-5 fw-bold mb-3">{{ $course->title }}</h1>
                        <p class="lead text-muted mb-4">{{ $course->short_description }}</p>
                        
                        @if($enrollment->progress > 0)
                            <div class="alert alert-info mb-4">
                                <i class="fas fa-info-circle me-2"></i>
                                You're {{ number_format($enrollment->progress, 1) }}% through this course. Keep going!
                            </div>
                        @endif
                        
                        @if($course->lessons->where('status', 'published')->count() > 0)
                            @php
                                $nextLesson = $course->lessons->where('status', 'published')->first();
                                $lastCompletedLesson = Auth::user()->lessonProgress()
                                    ->whereIn('lesson_id', $course->lessons->pluck('id'))
                                    ->where('is_completed', true)
                                    ->latest()
                                    ->first();
                                
                                if ($lastCompletedLesson) {
                                    $nextLesson = $course->lessons
                                        ->where('status', 'published')
                                        ->where('order', '>', $lastCompletedLesson->lesson->order)
                                        ->first() ?? $course->lessons->where('status', 'published')->first();
                                }
                            @endphp
                            
                            <div class="d-flex justify-content-center gap-3">
                                @if($enrollment->progress > 0)
                                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}" class="btn btn-primary btn-lg">
                                        <i class="fas fa-play me-2"></i>Continue Learning
                                    </a>
                                @else
                                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}" class="btn btn-primary btn-lg">
                                        <i class="fas fa-play me-2"></i>Start Course
                                    </a>
                                @endif
                                
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-info-circle me-2"></i>Course Info
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                No lessons are available for this course yet. Please check back later.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Course Description -->
            @if($course->description)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h4 class="card-title">About This Course</h4>
                        <div class="card-text">
                            {!! nl2br(e($course->description)) !!}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Instructor Info -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h4 class="card-title">Your Instructor</h4>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $course->instructor->name }}</h5>
                            <p class="text-muted mb-0">Course Instructor</p>
                            @if($course->instructor->bio)
                                <p class="mt-2">{{ $course->instructor->bio }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
