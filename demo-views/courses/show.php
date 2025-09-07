<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($course->title) ?> - LMS Application</title>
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
                <a class="nav-link" href="/">Home</a>
                <a class="nav-link" href="/courses">Courses</a>
                <a class="nav-link" href="/login">Login</a>
                <a class="nav-link" href="/register">Register</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <!-- Course Content -->
            <div class="col-lg-8">
                <!-- Course Header -->
                <div class="mb-4">
                    <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded mb-3" style="height: 300px;">
                        <i class="fas fa-book fa-4x"></i>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-<?= $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') ?> fs-6">
                            <?= ucfirst($course->level) ?>
                        </span>
                        <?php if($course->is_featured): ?>
                            <span class="badge bg-info fs-6">Featured</span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($course->title) ?></h1>
                    <p class="lead text-muted mb-4"><?= htmlspecialchars($course->short_description) ?></p>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user text-primary me-2"></i>
                                <span><strong>Instructor:</strong> <?= htmlspecialchars($course->instructor->name) ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock text-primary me-2"></i>
                                <span><strong>Duration:</strong> <?= $course->duration_hours ?> hours</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-users text-primary me-2"></i>
                                <span><strong>Students:</strong> <?= $course->enrolled_students_count ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-book-open text-primary me-2"></i>
                                <span><strong>Lessons:</strong> <?= $course->total_lessons ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Description -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h3 class="card-title">About This Course</h3>
                        <div class="card-text">
                            <p>This comprehensive course covers all the essential topics you need to master <?= htmlspecialchars($course->title) ?>. 
                            You'll learn through hands-on projects, real-world examples, and interactive exercises.</p>
                            
                            <p><strong>What you'll learn:</strong></p>
                            <ul>
                                <li>Core concepts and fundamentals</li>
                                <li>Best practices and industry standards</li>
                                <li>Practical implementation techniques</li>
                                <li>Real-world project development</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Course Curriculum -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Course Curriculum</h3>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Demo Mode:</strong> This shows sample lessons. In the full version, lessons would be dynamically loaded from the database.
                        </div>
                        
                        <div class="list-group list-group-flush">
                            <?php 
                            $sampleLessons = [
                                'Introduction and Setup',
                                'Core Concepts',
                                'Hands-on Practice',
                                'Advanced Techniques',
                                'Project Development',
                                'Best Practices',
                                'Testing and Debugging',
                                'Deployment'
                            ];
                            
                            foreach($sampleLessons as $index => $lesson): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary rounded-pill me-3"><?= $index + 1 ?></span>
                                        <div>
                                            <h6 class="mb-1"><?= $lesson ?></h6>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?= rand(15, 45) ?> minutes
                                                <i class="fas fa-play ms-2 me-1"></i>Video
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center">
                                        <?php if($index === 0): ?>
                                            <span class="badge bg-success me-2">Free</span>
                                        <?php endif; ?>
                                        
                                        <button class="btn btn-sm btn-outline-primary" onclick="demoLesson('<?= $lesson ?>')">
                                            <i class="fas fa-play me-1"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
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
                                <?= $course->price == 0 ? 'Free' : '$' . number_format($course->price, 2) ?>
                            </h2>
                            <?php if($course->price > 0): ?>
                                <small class="text-muted">One-time payment</small>
                            <?php endif; ?>
                        </div>

                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>Demo Mode: Enrollment simulation
                        </div>
                        
                        <button type="button" class="btn btn-primary btn-lg w-100 mb-3" onclick="demoEnroll()">
                            <i class="fas fa-plus me-2"></i>Enroll Now (Demo)
                        </button>

                        <!-- Course Features -->
                        <div class="text-start">
                            <h6 class="fw-bold mb-3">This course includes:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-video text-primary me-2"></i>
                                    <?= rand(8, 15) ?> Video lessons
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-file-alt text-primary me-2"></i>
                                    <?= rand(3, 8) ?> Documents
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
                                <h6 class="mb-0"><?= htmlspecialchars($course->instructor->name) ?></h6>
                                <small class="text-muted">Course Instructor</small>
                            </div>
                        </div>
                        
                        <p class="card-text small text-muted">Experienced educator with years of industry experience in teaching and practical application.</p>
                        
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h6 class="mb-0"><?= rand(5, 20) ?></h6>
                                    <small class="text-muted">Courses</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h6 class="mb-0"><?= rand(500, 2000) ?></h6>
                                <small class="text-muted">Students</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function demoEnroll() {
            alert('Demo Mode: In the full Laravel application, this would:\n\n' +
                  '1. Check user authentication\n' +
                  '2. Process enrollment (free or paid)\n' +
                  '3. Create enrollment record\n' +
                  '4. Redirect to learning interface\n' +
                  '5. Send confirmation email');
        }
        
        function demoLesson(lessonName) {
            alert('Demo Mode: Would open lesson viewer for:\n"' + lessonName + '"\n\n' +
                  'Features would include:\n' +
                  '- Video/content player\n' +
                  '- Progress tracking\n' +
                  '- Note taking\n' +
                  '- Next/Previous navigation');
        }
    </script>
</body>
</html>
