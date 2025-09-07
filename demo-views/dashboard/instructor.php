<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard - LMS Application</title>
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
        <!-- Welcome Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-6 fw-bold">Instructor Dashboard</h1>
                <p class="lead text-muted">Manage your courses and track student progress</p>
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
                        <h3 class="fw-bold">5</h3>
                        <p class="text-muted mb-0">Total Courses</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">247</h3>
                        <p class="text-muted mb-0">Total Students</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">$2,450</h3>
                        <p class="text-muted mb-0">Total Revenue</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-star fa-2x"></i>
                        </div>
                        <h3 class="fw-bold">4.8</h3>
                        <p class="text-muted mb-0">Avg Rating</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Quick Actions -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" onclick="demoAction('create course')">
                                <i class="fas fa-plus me-2"></i>Create New Course
                            </button>
                            <button class="btn btn-outline-primary" onclick="demoAction('add lesson')">
                                <i class="fas fa-video me-2"></i>Add Lesson
                            </button>
                            <button class="btn btn-outline-success" onclick="demoAction('view analytics')">
                                <i class="fas fa-chart-bar me-2"></i>View Analytics
                            </button>
                            <button class="btn btn-outline-info" onclick="demoAction('student messages')">
                                <i class="fas fa-envelope me-2"></i>Student Messages
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="card-title mb-0">Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">New Enrollment</h6>
                                        <small class="text-muted">Laravel Fundamentals - 2 hours ago</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">New Review</h6>
                                        <small class="text-muted">5 stars - Web Development - 5 hours ago</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-question"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Student Question</h6>
                                        <small class="text-muted">PHP Basics - 1 day ago</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Courses -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">My Courses</h4>
                        <button class="btn btn-primary btn-sm" onclick="demoAction('create course')">
                            <i class="fas fa-plus me-1"></i>New Course
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Demo Mode:</strong> This shows sample courses with management options.
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Students</th>
                                        <th>Status</th>
                                        <th>Revenue</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-book"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">Laravel Fundamentals</h6>
                                                    <small class="text-muted">Created 3 months ago</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">89</span>
                                            <small class="text-muted d-block">+5 this week</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">Published</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">$890</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="demoAction('edit course')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-info" onclick="demoAction('view analytics')">
                                                    <i class="fas fa-chart-bar"></i>
                                                </button>
                                                <button class="btn btn-outline-success" onclick="demoAction('add lesson')">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-success text-white rounded d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-book"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">Web Development Bootcamp</h6>
                                                    <small class="text-muted">Created 6 months ago</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">156</span>
                                            <small class="text-muted d-block">+12 this week</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">Published</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">$1,560</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="demoAction('edit course')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-info" onclick="demoAction('view analytics')">
                                                    <i class="fas fa-chart-bar"></i>
                                                </button>
                                                <button class="btn btn-outline-success" onclick="demoAction('add lesson')">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-warning text-white rounded d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-book"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">Advanced PHP Techniques</h6>
                                                    <small class="text-muted">Created 1 month ago</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">23</span>
                                            <small class="text-muted d-block">+8 this week</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">Draft</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-muted">$0</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="demoAction('edit course')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-outline-success" onclick="demoAction('publish course')">
                                                    <i class="fas fa-upload"></i>
                                                </button>
                                                <button class="btn btn-outline-success" onclick="demoAction('add lesson')">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function demoAction(action) {
            const actions = {
                'create course': 'Would redirect to course creation form with:\n- Course details form\n- Thumbnail upload\n- Pricing options\n- Publishing settings',
                'edit course': 'Would open course editor with:\n- Edit course information\n- Manage lessons\n- View student progress\n- Update pricing',
                'add lesson': 'Would open lesson creation form with:\n- Lesson content editor\n- Video/file upload\n- Content type selection\n- Order management',
                'view analytics': 'Would show detailed analytics:\n- Student enrollment trends\n- Revenue reports\n- Completion rates\n- Student feedback',
                'student messages': 'Would show student communication:\n- Q&A from students\n- Course discussions\n- Direct messages\n- Announcements',
                'publish course': 'Would publish the draft course:\n- Review course content\n- Set pricing\n- Make publicly available\n- Send notifications'
            };
            
            alert('Demo Mode: ' + action.charAt(0).toUpperCase() + action.slice(1) + '\n\n' + 
                  (actions[action] || 'This feature would be available in the full Laravel application.'));
        }
    </script>
</body>
</html>
