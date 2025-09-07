@extends('layouts.app')

@section('title', 'Create Lesson - LMS Application')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-plus me-2"></i>Add New Lesson to "{{ $course->title }}"
                    </h3>
                </div>
                
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('lessons.store', $course) }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Lesson Title *</label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title') }}" 
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="order" class="form-label">Lesson Order *</label>
                                    <input type="number" 
                                           class="form-control @error('order') is-invalid @enderror" 
                                           id="order" 
                                           name="order" 
                                           value="{{ old('order', $course->lessons->count() + 1) }}" 
                                           min="1" 
                                           required>
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Lesson Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="content_type" class="form-label">Content Type *</label>
                                    <select class="form-select @error('content_type') is-invalid @enderror" 
                                            id="content_type" 
                                            name="content_type" 
                                            required>
                                        <option value="">Select Content Type</option>
                                        <option value="text" {{ old('content_type') == 'text' ? 'selected' : '' }}>Text</option>
                                        <option value="video" {{ old('content_type') == 'video' ? 'selected' : '' }}>Video</option>
                                        <option value="audio" {{ old('content_type') == 'audio' ? 'selected' : '' }}>Audio</option>
                                        <option value="document" {{ old('content_type') == 'document' ? 'selected' : '' }}>Document</option>
                                        <option value="quiz" {{ old('content_type') == 'quiz' ? 'selected' : '' }}>Quiz</option>
                                    </select>
                                    @error('content_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="duration_minutes" class="form-label">Duration (Minutes) *</label>
                                    <input type="number" 
                                           class="form-control @error('duration_minutes') is-invalid @enderror" 
                                           id="duration_minutes" 
                                           name="duration_minutes" 
                                           value="{{ old('duration_minutes') }}" 
                                           min="1" 
                                           required>
                                    @error('duration_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="video_url_field" style="display: none;">
                            <label for="video_url" class="form-label">Video URL</label>
                            <input type="url" 
                                   class="form-control @error('video_url') is-invalid @enderror" 
                                   id="video_url" 
                                   name="video_url" 
                                   value="{{ old('video_url') }}" 
                                   placeholder="https://youtube.com/watch?v=...">
                            <div class="form-text">YouTube, Vimeo, or direct video URL</div>
                            @error('video_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" id="file_field" style="display: none;">
                            <label for="file" class="form-label">Upload File</label>
                            <input type="file" 
                                   class="form-control @error('file') is-invalid @enderror" 
                                   id="file" 
                                   name="file" 
                                   accept=".pdf,.doc,.docx,.mp4,.mp3,.avi,.mov">
                            <div class="form-text">Supported formats: PDF, DOC, DOCX, MP4, MP3, AVI, MOV (max 50MB)</div>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Lesson Content *</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" 
                                      name="content" 
                                      rows="10" 
                                      required>{{ old('content') }}</textarea>
                            <div class="form-text">Main lesson content, instructions, or quiz questions</div>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="is_free" 
                                       name="is_free" 
                                       value="1" 
                                       {{ old('is_free') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_free">
                                    Make this lesson free (accessible without enrollment)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Lesson
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contentType = document.getElementById('content_type');
    const videoUrlField = document.getElementById('video_url_field');
    const fileField = document.getElementById('file_field');
    
    function toggleFields() {
        const type = contentType.value;
        
        // Hide all conditional fields
        videoUrlField.style.display = 'none';
        fileField.style.display = 'none';
        
        // Show relevant fields based on content type
        if (type === 'video') {
            videoUrlField.style.display = 'block';
            fileField.style.display = 'block';
        } else if (type === 'audio' || type === 'document') {
            fileField.style.display = 'block';
        }
    }
    
    contentType.addEventListener('change', toggleFields);
    toggleFields(); // Initial call
});
</script>
@endsection
