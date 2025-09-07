<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Student dashboard
     */
    public function studentDashboard()
    {
        $user = Auth::user();
        
        $enrollments = Enrollment::with(['course.instructor'])
            ->where('user_id', $user->id)
            ->orderBy('enrolled_at', 'desc')
            ->get();

        $featuredCourses = Course::with('instructor')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->limit(6)
            ->get();

        return view('dashboard.student', compact('enrollments', 'featuredCourses'));
    }

    /**
     * Instructor dashboard
     */
    public function instructorDashboard()
    {
        $user = Auth::user();
        
        $courses = Course::where('instructor_id', $user->id)
            ->withCount(['enrollments', 'lessons'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalStudents = Enrollment::whereIn('course_id', $user->taughtCourses->pluck('id'))->count();
        $totalCourses = $courses->count();
        $publishedCourses = $courses->where('status', 'published')->count();

        return view('dashboard.instructor', compact('courses', 'totalStudents', 'totalCourses', 'publishedCourses'));
    }

    /**
     * Admin dashboard
     */
    public function adminDashboard()
    {
        $totalUsers = User::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();
        $totalInstructors = User::where('role', 'instructor')->count();

        $recentCourses = Course::with('instructor')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers', 
            'totalCourses', 
            'totalEnrollments', 
            'totalInstructors',
            'recentCourses',
            'recentUsers'
        ));
    }
}
