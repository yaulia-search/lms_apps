<?php
// Quick start server for reviewing the LMS application
echo "🎓 LMS Application - Quick Review Mode\n";
echo "=====================================\n\n";

echo "📁 Application Structure:\n";
echo "- Models: User, Course, Lesson, Enrollment, LessonProgress\n";
echo "- Controllers: Auth, Course, Lesson, Dashboard\n";
echo "- Views: Bootstrap 5 responsive design\n";
echo "- Features: Multi-role system, Progress tracking, File uploads\n\n";

echo "🔍 Key Files to Review:\n";
echo "- app/Models/ - Database models and relationships\n";
echo "- app/Http/Controllers/ - Business logic\n";
echo "- resources/views/ - Frontend templates\n";
echo "- routes/web.php - Application routes\n";
echo "- database/migrations/ - Database structure\n\n";

echo "🚀 To run with full features:\n";
echo "1. Install: composer install\n";
echo "2. Setup: php artisan migrate\n";
echo "3. Serve: php artisan serve\n\n";

echo "📋 Application Features:\n";
echo "✅ User Authentication (Login/Register)\n";
echo "✅ Role-based Access (Admin/Instructor/Student)\n";
echo "✅ Course Management with CMS\n";
echo "✅ Lesson System (Text/Video/Audio/Documents)\n";
echo "✅ Progress Tracking\n";
echo "✅ File Upload Support\n";
echo "✅ Responsive Bootstrap UI\n";
echo "✅ Security & Authorization\n\n";

// Show file structure
function showDirectory($dir, $prefix = '') {
    if (!is_dir($dir)) return;
    
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $path = $dir . '/' . $item;
        if (is_dir($path)) {
            echo $prefix . "📁 " . $item . "/\n";
            if (in_array($item, ['app', 'resources', 'database'])) {
                showDirectory($path, $prefix . "  ");
            }
        } else {
            $ext = pathinfo($item, PATHINFO_EXTENSION);
            $icon = match($ext) {
                'php' => '🐘',
                'blade.php' => '🔧',
                'js' => '📜',
                'css' => '🎨',
                'json' => '📋',
                'md' => '📖',
                default => '📄'
            };
            echo $prefix . $icon . " " . $item . "\n";
        }
    }
}

echo "📂 Project Structure:\n";
showDirectory(__DIR__);
?>
