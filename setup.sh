#!/bin/bash

echo "🎓 LMS Application Setup Script"
echo "================================"

# Check if we're in the right directory
if [ ! -f "composer.json" ]; then
    echo "❌ Error: Please run this script from the lms-app directory"
    exit 1
fi

echo "📦 Installing PHP dependencies..."
# For now, we'll create a simple autoloader since composer might not be available
mkdir -p vendor/autoload
cat > vendor/autoload.php << 'EOF'
<?php
// Simple autoloader for development
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load Laravel helpers
if (!function_exists('config')) {
    function config($key = null, $default = null) {
        return $default;
    }
}

if (!function_exists('env')) {
    function env($key, $default = null) {
        return $_ENV[$key] ?? $default;
    }
}
EOF

echo "🔧 Setting up environment..."
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo "✅ Environment file created"
fi

echo "🗄️  Database setup instructions:"
echo "1. Install MySQL: brew install mysql"
echo "2. Start MySQL: brew services start mysql"
echo "3. Create database: mysql -u root -e 'CREATE DATABASE lms_app;'"
echo "4. Update .env file with your database credentials"

echo "🚀 To run the application:"
echo "1. Start PHP server: php -S localhost:8000 -t public"
echo "2. Visit: http://localhost:8000"

echo ""
echo "📋 Quick test without database:"
echo "You can test the frontend by running: php -S localhost:8000 -t public"

chmod +x setup.sh
