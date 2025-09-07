<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Courses - LMS Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
                        <form method="GET" action="/courses">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="search" class="form-label">Search Courses</label>
                                    <input type="text" class="form-control" id="search" name="search" placeholder="Enter course title...">
                                </div>
                                <div class="col-md-3">
                                    <label for="level" class="form-label">Level</label>
                                    <select class="form-select" id="level" name="level">
                                        <option value="">All Levels</option>
                                        <option value="beginner">Beginner</option>
                                        <option value="intermediate">Intermediate</option>
                                        <option value="advanced">Advanced</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="price" class="form-label">Price</label>
                                    <select class="form-select" id="price" name="price">
                                        <option value="">All Prices</option>
                                        <option value="free">Free</option>
                                        <option value="paid">Paid</option>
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
            <?php foreach($courses as $course): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card course-card h-100 border-0 shadow-sm">
                        <div class="bg-primary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-book fa-3x"></i>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-<?= $course->level === 'beginner' ? 'success' : ($course->level === 'intermediate' ? 'warning' : 'danger') ?>">
                                    <?= ucfirst($course->level) ?>
                                </span>
                                <?php if($course->is_featured): ?>
                                    <span class="badge bg-info">Featured</span>
                                <?php endif; ?>
                            </div>
                            
                            <h5 class="card-title"><?= htmlspecialchars($course->title) ?></h5>
                            <p class="card-text text-muted flex-grow-1"><?= htmlspecialchars($course->short_description) ?></p>
                            
                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($course->instructor->name) ?>
                                </small>
                                <small class="text-muted d-block">
                                    <i class="fas fa-clock me-1"></i><?= $course->duration_hours ?> hours
                                </small>
                                <small class="text-muted d-block">
                                    <i class="fas fa-users me-1"></i><?= $course->enrolled_students_count ?> students
                                </small>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0 text-primary">
                                    <?= $course->price == 0 ? 'Free' : '$' . number_format($course->price, 2) ?>
                                </span>
                                <a href="/courses/show?id=<?= $course->id ?>" class="btn btn-primary">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
