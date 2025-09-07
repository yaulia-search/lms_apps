<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to LMS Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .navbar-brand { font-weight: bold; font-size: 1.5rem; }
        .course-card { transition: transform 0.2s; }
        .course-card:hover { transform: translateY(-5px); }
    </style>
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

    <!-- Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Learn Without yayan</h1>
                    <p class="lead mb-4">Discover thousands of courses, build new skills, and advance your career with our comprehensive Learning Management System.</p>
                    <div class="d-flex gap-3">
                        <a href="/courses" class="btn btn-light btn-lg">
                            <i class="fas fa-book me-2"></i>Browse Courses
                        </a>
                        <a href="/register" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Get Started
                        </a>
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
                <?php foreach(array_slice($courses, 0, 3) as $course): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card course-card h-100 border-0 shadow-sm">
                            <div class="bg-primary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-book fa-3x"></i>
                            </div>
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($course->title) ?></h5>
                                <p class="card-text text-muted flex-grow-1"><?= htmlspecialchars($course->short_description) ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i><?= htmlspecialchars($course->instructor->name) ?>
                                    </small>
                                    <span class="badge bg-<?= $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($course->level) ?>
                                    </span>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 mb-0 text-primary">
                                        <?= $course->price == 0 ? 'Free' : '$' . number_format($course->price, 2) ?>
                                    </span>
                                    <a href="/courses/show?id=<?= $course->id ?>" class="btn btn-primary">
                                        View Course
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="/courses" class="btn btn-outline-primary btn-lg">
                    View All Courses <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="py-5">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <h3 class="display-4 fw-bold text-primary">50+</h3>
                        <p class="text-muted mb-0">Active Courses</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <h3 class="display-4 fw-bold text-success">1,200+</h3>
                        <p class="text-muted mb-0">Students</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <h3 class="display-4 fw-bold text-info">25+</h3>
                        <p class="text-muted mb-0">Instructors</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <h3 class="display-4 fw-bold text-warning">5,000+</h3>
                        <p class="text-muted mb-0">Enrollments</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>LMS Application</h5>
                    <p>Your gateway to online learning and education.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2025 LMS App. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
