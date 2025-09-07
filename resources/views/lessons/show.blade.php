@extends('layouts.app')

@section('title', $lesson->title . ' - ' . $course->title)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Lesson Content -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">{{ $lesson->title }}</h4>
                            <small class="text-muted">
                                <a href="{{ route('courses.show', $course) }}" class="text-decoration-none">{{ $course->title }}</a>
                                <i class="fas fa-chevron-right mx-2"></i>
                                Lesson {{ $lesson->order }}
                            </small>
                        </div>
                        
                        @auth
                            @if($progress && !$progress->is_completed)
                                <button type="button" class="btn btn-success" id="completeBtn">
                                    <i class="fas fa-check me-2"></i>Mark Complete
                                </button>
                            @elseif($progress && $progress->is_completed)
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check me-1"></i>Completed
                                </span>
                            @endif
                        @endauth
                    </div>
                </div>
                
                <div class="card-body p-4">
                    @if($lesson->description)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>{{ $lesson->description }}
                        </div>
                    @endif

                    <!-- Video Content -->
                    @if($lesson->content_type === 'video' && $lesson->video_url)
                        <div class="mb-4">
                            <div class="ratio ratio-16x9">
                                @if(str_contains($lesson->video_url, 'youtube.com') || str_contains($lesson->video_url, 'youtu.be'))
                                    @php
                                        $videoId = '';
                                        if (str_contains($lesson->video_url, 'youtube.com/watch?v=')) {
                                            $videoId = substr($lesson->video_url, strpos($lesson->video_url, 'v=') + 2);
                                        } elseif (str_contains($lesson->video_url, 'youtu.be/')) {
                                            $videoId = substr($lesson->video_url, strrpos($lesson->video_url, '/') + 1);
                                        }
                                        $videoId = explode('&', $videoId)[0];
                                    @endphp
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" allowfullscreen></iframe>
                                @else
                                    <video controls class="w-100">
                                        <source src="{{ $lesson->video_url }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Audio Content -->
                    @if($lesson->content_type === 'audio' && $lesson->file_path)
                        <div class="mb-4">
                            <audio controls class="w-100">
                                <source src="{{ Storage::url($lesson->file_path) }}" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>
                        </div>
                    @endif

                    <!-- Document Content -->
                    @if($lesson->content_type === 'document' && $lesson->file_path)
                        <div class="mb-4">
                            <div class="alert alert-primary">
                                <i class="fas fa-file-download me-2"></i>
                                <a href="{{ Storage::url($lesson->file_path) }}" target="_blank" class="text-decoration-none">
                                    Download Course Material
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Lesson Content -->
                    <div class="lesson-content">
                        {!! nl2br(e($lesson->content)) !!}
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="d-flex justify-content-between mt-4">
                @if($lesson->previous_lesson)
                    <a href="{{ route('lessons.show', [$course, $lesson->previous_lesson]) }}" class="btn btn-outline-primary">
                        <i class="fas fa-chevron-left me-2"></i>Previous Lesson
                    </a>
                @else
                    <div></div>
                @endif

                @if($lesson->next_lesson)
                    <a href="{{ route('lessons.show', [$course, $lesson->next_lesson]) }}" class="btn btn-primary">
                        Next Lesson<i class="fas fa-chevron-right ms-2"></i>
                    </a>
                @else
                    <a href="{{ route('courses.show', $course) }}" class="btn btn-success">
                        <i class="fas fa-trophy me-2"></i>Course Complete
                    </a>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-list me-2"></i>Course Content
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($course->lessons as $courseLesson)
                            <a href="{{ route('lessons.show', [$course, $courseLesson]) }}" 
                               class="list-group-item list-group-item-action {{ $courseLesson->id === $lesson->id ? 'active' : '' }}">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-light text-dark rounded-pill me-2">{{ $courseLesson->order }}</span>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 {{ $courseLesson->id === $lesson->id ? 'text-white' : '' }}">
                                            {{ Str::limit($courseLesson->title, 30) }}
                                        </h6>
                                        <small class="{{ $courseLesson->id === $lesson->id ? 'text-white-50' : 'text-muted' }}">
                                            <i class="fas fa-clock me-1"></i>{{ $courseLesson->duration_minutes }}min
                                        </small>
                                    </div>
                                    
                                    @auth
                                        @if($courseLesson->isCompletedBy(Auth::user()))
                                            <i class="fas fa-check-circle text-success"></i>
                                        @endif
                                    @endauth
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Lesson Info -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="card-title">Lesson Details</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-clock text-primary me-2"></i>
                            Duration: {{ $lesson->duration_minutes }} minutes
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-{{ $lesson->content_type === 'video' ? 'play' : ($lesson->content_type === 'audio' ? 'volume-up' : 'file') }} text-primary me-2"></i>
                            Type: {{ ucfirst($lesson->content_type) }}
                        </li>
                        @if($lesson->is_free)
                            <li class="mb-2">
                                <i class="fas fa-gift text-success me-2"></i>
                                Free Lesson
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const completeBtn = document.getElementById('completeBtn');
    let startTime = Date.now();
    
    // Track time spent
    setInterval(function() {
        const timeSpent = Math.floor((Date.now() - startTime) / 1000);
        if (timeSpent > 0 && timeSpent % 30 === 0) { // Update every 30 seconds
            fetch('{{ route("lessons.time-spent", [$course, $lesson]) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    time_spent: 30
                })
            });
        }
    }, 1000);
    
    // Mark as complete
    if (completeBtn) {
        completeBtn.addEventListener('click', function() {
            fetch('{{ route("lessons.complete", [$course, $lesson]) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    completeBtn.innerHTML = '<i class="fas fa-check me-1"></i>Completed';
                    completeBtn.className = 'badge bg-success fs-6';
                    completeBtn.disabled = true;
                    
                    // Show success message
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show';
                    alert.innerHTML = `
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.querySelector('.container-fluid').insertBefore(alert, document.querySelector('.row'));
                    
                    // Auto redirect to next lesson after 2 seconds
                    if (data.next_lesson) {
                        setTimeout(() => {
                            window.location.href = data.next_lesson;
                        }, 2000);
                    }
                }
            });
        });
    }
});
</script>
@endauth
@endsection
