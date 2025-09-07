<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course - LMS Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-graduation-cap me-2"></i>LMS App
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>Demo Instructor
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/dashboard">Dashboard</a></li>
                        <li><a class="dropdown-item" href="/instructor/courses">My Courses</a></li>
                        <li><a class="dropdown-item" href="/">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="mb-4">
                    <h1 class="display-6 fw-bold">Create New Course</h1>
                    <p class="lead text-muted">Share your knowledge with students around the world</p>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Demo Mode:</strong> This form simulates course creation. In the full Laravel version, this would save to the database and handle file uploads.
                </div>

                <!-- Course Creation Form -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form id="courseForm" onsubmit="demoSubmit(event)">
                            <!-- Basic Information -->
                            <div class="mb-4">
                                <h4 class="card-title mb-3">Basic Information</h4>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Course Title *</label>
                                    <input type="text" class="form-control" id="title" name="title" required 
                                           placeholder="e.g., Complete Web Development Bootcamp">
                                    <div class="form-text">Choose a clear, descriptive title that tells students what they'll learn</div>
                                </div>

                                <div class="mb-3">
                                    <label for="short_description" class="form-label">Short Description *</label>
                                    <textarea class="form-control" id="short_description" name="short_description" rows="2" required
                                              placeholder="Brief description that appears in course listings"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Full Description *</label>
                                    <textarea class="form-control" id="description" name="description" rows="6" required
                                              placeholder="Detailed course description, what students will learn, prerequisites, etc."></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="level" class="form-label">Course Level *</label>
                                        <select class="form-select" id="level" name="level" required>
                                            <option value="">Select Level</option>
                                            <option value="beginner">Beginner</option>
                                            <option value="intermediate">Intermediate</option>
                                            <option value="advanced">Advanced</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="duration_hours" class="form-label">Duration (Hours) *</label>
                                        <input type="number" class="form-control" id="duration_hours" name="duration_hours" 
                                               min="1" max="200" required placeholder="e.g., 10">
                                    </div>
                                </div>
                            </div>

                            <!-- Pricing -->
                            <div class="mb-4">
                                <h4 class="card-title mb-3">Pricing</h4>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="price" class="form-label">Price (USD)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" id="price" name="price" 
                                                   min="0" step="0.01" placeholder="0.00">
                                        </div>
                                        <div class="form-text">Set to 0 for free courses</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check mt-4">
                                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured">
                                            <label class="form-check-label" for="is_featured">
                                                Featured Course
                                            </label>
                                            <div class="form-text">Featured courses appear prominently on the homepage</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Course Thumbnail -->
                            <div class="mb-4">
                                <h4 class="card-title mb-3">Course Thumbnail</h4>
                                
                                <div class="mb-3">
                                    <label for="thumbnail" class="form-label">Upload Thumbnail Image</label>
                                    <input type="file" class="form-control" id="thumbnail" name="thumbnail" 
                                           accept="image/*" onchange="previewImage(event)">
                                    <div class="form-text">Recommended size: 1280x720px (16:9 ratio). Max file size: 2MB</div>
                                </div>

                                <!-- Image Preview -->
                                <div id="imagePreview" class="d-none">
                                    <div class="border rounded p-3 text-center">
                                        <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeImage()">
                                                <i class="fas fa-trash me-1"></i>Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Course Settings -->
                            <div class="mb-4">
                                <h4 class="card-title mb-3">Course Settings</h4>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="status" class="form-label">Status *</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="draft">Draft</option>
                                            <option value="published">Published</option>
                                        </select>
                                        <div class="form-text">Draft courses are only visible to you</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="language" class="form-label">Language</label>
                                        <select class="form-select" id="language" name="language">
                                            <option value="en">English</option>
                                            <option value="es">Spanish</option>
                                            <option value="fr">French</option>
                                            <option value="de">German</option>
                                            <option value="pt">Portuguese</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Course Tags -->
                            <div class="mb-4">
                                <h4 class="card-title mb-3">Tags & Categories</h4>
                                
                                <div class="mb-3">
                                    <label for="tags" class="form-label">Tags</label>
                                    <input type="text" class="form-control" id="tags" name="tags" 
                                           placeholder="e.g., web development, javascript, react (comma separated)">
                                    <div class="form-text">Add relevant tags to help students find your course</div>
                                </div>

                                <div class="mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-select" id="category" name="category">
                                        <option value="">Select Category</option>
                                        <option value="web-development">Web Development</option>
                                        <option value="mobile-development">Mobile Development</option>
                                        <option value="data-science">Data Science</option>
                                        <option value="design">Design</option>
                                        <option value="business">Business</option>
                                        <option value="marketing">Marketing</option>
                                        <option value="photography">Photography</option>
                                        <option value="music">Music</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex justify-content-between">
                                <a href="/instructor/courses" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                
                                <div>
                                    <button type="button" class="btn btn-outline-primary me-2" onclick="saveDraft()">
                                        <i class="fas fa-save me-2"></i>Save as Draft
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check me-2"></i>Create Course
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Next Steps Info -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-lightbulb text-warning me-2"></i>What's Next?
                        </h5>
                        <p class="card-text">After creating your course, you'll be able to:</p>
                        <ul class="mb-0">
                            <li>Add lessons with video, text, and other content</li>
                            <li>Organize lessons into sections</li>
                            <li>Set up quizzes and assignments</li>
                            <li>Preview your course before publishing</li>
                            <li>Track student enrollment and progress</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        }

        function removeImage() {
            document.getElementById('thumbnail').value = '';
            document.getElementById('imagePreview').classList.add('d-none');
        }

        function saveDraft() {
            alert('Demo Mode: Course would be saved as draft\n\n' +
                  'Features in full version:\n' +
                  '- Save form data to database\n' +
                  '- Upload and process thumbnail image\n' +
                  '- Generate course slug\n' +
                  '- Redirect to course management\n' +
                  '- Show success notification');
        }

        function demoSubmit(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            const courseData = {};
            
            for (let [key, value] of formData.entries()) {
                courseData[key] = value;
            }
            
            alert('Demo Mode: Course Creation Successful!\n\n' +
                  'Course Title: ' + (courseData.title || 'Not specified') + '\n' +
                  'Level: ' + (courseData.level || 'Not specified') + '\n' +
                  'Price: $' + (courseData.price || '0') + '\n' +
                  'Status: ' + (courseData.status || 'draft') + '\n\n' +
                  'In the full Laravel version, this would:\n' +
                  '- Validate all form data\n' +
                  '- Upload and process thumbnail\n' +
                  '- Save course to database\n' +
                  '- Redirect to lesson creation\n' +
                  '- Send confirmation email');
        }

        // Form validation feedback
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('courseForm');
            const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                });
            });
        });
    </script>
</body>
</html>
