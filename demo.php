<?php
// Simple demo server to showcase the LMS views
$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($request_uri, PHP_URL_PATH);

// Simple routing
switch ($path) {
    case '/':
        include 'demo-views/welcome.html';
        break;
    case '/courses':
        include 'demo-views/courses.html';
        break;
    case '/login':
        include 'demo-views/login.html';
        break;
    default:
        include 'demo-views/welcome.html';
        break;
}
?>
