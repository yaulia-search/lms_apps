<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - LMS Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .progress-bar-custom { height: 8px; }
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
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>Demo Student
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/dashboard">Dashboard</a></li>
                        <li><a class="dropdown-item" href="/">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Welcome Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-6 fw-bold">Welcome back, Demo Student!</h1>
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
                        <h3 class="fw-bold">3</h3>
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
                        <h3 class="fw-bold">1</h3>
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
                        <h3 class="fw-bold">2</h3>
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
                        <h3 class="fw-bold">67%</h3>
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
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Demo Mode:</strong> This shows sample enrolled courses with progress tracking.
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card border">
                                    <div class="bg-primary text-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                        <i class="fas fa-book fa-2x"></i>
                                    </div>
                                    
                                    <div class="card-body">
                                        <h6 class="card-title">Laravel Fundamentals</h6>
                                        <p class="card-text small text-muted">
                                            <i class="fas fa-user me-1"></i>John Doe
                                        </p>
                                        
                                        <!-- Progress Bar -->
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">Progress</small>
                                                <small class="text-muted">75%</small>
                                            </div>
                                            <div class="progress progress-bar-custom">
                                                <div class="progress-bar" style="width: 75%"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-primary">In Progress</span>
                                            <button class="btn btn-sm btn-primary" onclick="alert('Demo: Would continue to lesson viewer')">Continue</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border">
                                    <div class="bg-success text-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                        <i class="fas fa-book fa-2x"></i>
                                    </div>
                                    
                                    <div class="card-body">
                                        <h6 class="card-title">Web Development Bootcamp</h6>
                                        <p class="card-text small text-muted">
                                            <i class="fas fa-user me-1"></i>Mike Johnson
                                        </p>
                                        
                                        <!-- Progress Bar -->
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">Progress</small>
                                                <small class="text-muted">100%</small>
                                            </div>
                                            <div class="progress progress-bar-custom">
                                                <div class="progress-bar bg-success" style="width: 100%"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-success">Completed</span>
                                            <button class="btn btn-sm btn-success" onclick="alert('Demo: Would show certificate')">Certificate</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="/courses" class="btn btn-outline-primary">
                                <i class="fas fa-search me-2"></i>Browse All Courses
                            </a>
                            <button class="btn btn-outline-success" onclick="alert('Demo: Would show free courses')">
                                <i class="fas fa-gift me-2"></i>Free Courses
                            </button>
                            <button class="btn btn-outline-info" onclick="alert('Demo: Would show beginner courses')">
                                <i class="fas fa-seedling me-2"></i>Beginner Courses
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="card-title mb-0">Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Completed Lesson 5</h6>
                                        <small class="text-muted">Laravel Fundamentals</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-play"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Started New Course</h6>
                                        <small class="text-muted">Advanced PHP Techniques</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
