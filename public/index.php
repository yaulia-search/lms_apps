<?php
// Standalone LMS Demo - No Laravel Dependencies Required

// Simple routing
$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($request_uri, PHP_URL_PATH);

// Helper functions
function view($template, $data = []) {
    extract($data);
    $file = __DIR__ . '/../demo-views/' . str_replace('.', '/', $template) . '.php';
    if (file_exists($file)) {
        include $file;
    } else {
        include __DIR__ . '/../demo-views/welcome.php';
    }
}

function route($name, $params = []) {
    $routes = [
        'home' => '/',
        'login' => '/login',
        'register' => '/register',
        'dashboard' => '/dashboard'
    ];
    return $routes[$name] ?? '/';
}

// Mock data
$courses = [
    (object)[
        'id' => 1,
        'title' => 'Laravel Fundamentals',
        'short_description' => 'Learn the basics of Laravel framework',
        'price' => 99.99,
        'level' => 'beginner',
        'is_featured' => true,
        'thumbnail' => null,
        'instructor' => (object)['name' => 'John Doe'],
        'enrolled_students_count' => 150,
        'total_lessons' => 12,
        'duration_hours' => 8
    ],
    (object)[
        'id' => 2,
        'title' => 'Advanced PHP Techniques',
        'short_description' => 'Master advanced PHP programming concepts',
        'price' => 149.99,
        'level' => 'advanced',
        'is_featured' => true,
        'thumbnail' => null,
        'instructor' => (object)['name' => 'Jane Smith'],
        'enrolled_students_count' => 89,
        'total_lessons' => 18,
        'duration_hours' => 12
    ],
    (object)[
        'id' => 3,
        'title' => 'Web Development Bootcamp',
        'short_description' => 'Complete web development from scratch',
        'price' => 0,
        'level' => 'beginner',
        'is_featured' => false,
        'thumbnail' => null,
        'instructor' => (object)['name' => 'Mike Johnson'],
        'enrolled_students_count' => 320,
        'total_lessons' => 25,
        'duration_hours' => 20
    ]
];

// Simple routing
switch ($path) {
    case '/':
        view('welcome', ['courses' => $courses]);
        break;
    case '/courses':
        view('courses.index', ['courses' => $courses]);
        break;
    case '/courses/show':
        $courseId = $_GET['id'] ?? 1;
        $course = $courses[0]; // Mock course
        view('courses.show', ['course' => $course]);
        break;
    case '/login':
        view('auth.login');
        break;
    case '/register':
        view('auth.register');
        break;
    case '/dashboard':
        view('dashboard.student');
        break;
    case '/dashboard/instructor':
        view('dashboard.instructor');
        break;
    case '/courses/create':
        view('courses.create');
        break;
    default:
        view('welcome', ['courses' => $courses]);
        break;
}
