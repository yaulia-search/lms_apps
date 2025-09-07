<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LessonController extends Controller
{
    /**
     * Show the form for creating a new lesson
     */
    public function create(Course $course)
    {
        $this->authorize('update', $course);
        return view('lessons.create', compact('course'));
    }

    /**
     * Store a newly created lesson
     */
    public function store(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'content_type' => 'required|in:text,video,audio,document,quiz',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
            'is_free' => 'boolean',
            'file' => 'nullable|file|mimes:pdf,doc,docx,mp4,mp3,avi,mov|max:51200', // 50MB max
        ]);

        $validated['course_id'] = $course->id;
        $validated['slug'] = Str::slug($validated['title']);

        // Handle file upload
        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('lesson-files', 'public');
        }

        $lesson = Lesson::create($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Lesson created successfully!');
    }

    /**
     * Display the specified lesson
     */
    public function show(Course $course, Lesson $lesson)
    {
        // Check if user is enrolled or if lesson is free
        if (!Auth::check()) {
            if (!$lesson->is_free) {
                return redirect()->route('login');
            }
        } else {
            $enrollment = Enrollment::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->first();

            if (!$enrollment && !$lesson->is_free) {
                return redirect()->route('courses.show', $course)
                    ->with('error', 'You must enroll in this course to access this lesson.');
            }
        }

        $lesson->load('course');
        
        // Get or create lesson progress for authenticated users
        $progress = null;
        if (Auth::check()) {
            $progress = LessonProgress::firstOrCreate([
                'user_id' => Auth::id(),
                'lesson_id' => $lesson->id,
            ]);
        }

        return view('lessons.show', compact('course', 'lesson', 'progress'));
    }

    /**
     * Show the form for editing the lesson
     */
    public function edit(Course $course, Lesson $lesson)
    {
        $this->authorize('update', $course);
        return view('lessons.edit', compact('course', 'lesson'));
    }

    /**
     * Update the specified lesson
     */
    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'content_type' => 'required|in:text,video,audio,document,quiz',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
            'status' => 'required|in:draft,published',
            'is_free' => 'boolean',
            'file' => 'nullable|file|mimes:pdf,doc,docx,mp4,mp3,avi,mov|max:51200',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file
            if ($lesson->file_path) {
                Storage::disk('public')->delete($lesson->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('lesson-files', 'public');
        }

        $lesson->update($validated);

        return redirect()->route('lessons.show', [$course, $lesson])
            ->with('success', 'Lesson updated successfully!');
    }

    /**
     * Remove the specified lesson
     */
    public function destroy(Course $course, Lesson $lesson)
    {
        $this->authorize('update', $course);

        // Delete file
        if ($lesson->file_path) {
            Storage::disk('public')->delete($lesson->file_path);
        }

        $lesson->delete();

        return redirect()->route('courses.show', $course)
            ->with('success', 'Lesson deleted successfully!');
    }

    /**
     * Mark lesson as completed
     */
    public function complete(Course $course, Lesson $lesson)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $progress = LessonProgress::firstOrCreate([
            'user_id' => Auth::id(),
            'lesson_id' => $lesson->id,
        ]);

        if (!$progress->is_completed) {
            $progress->markAsCompleted();
        }

        return response()->json([
            'success' => true,
            'message' => 'Lesson marked as completed!',
            'next_lesson' => $lesson->next_lesson ? route('lessons.show', [$course, $lesson->next_lesson]) : null
        ]);
    }

    /**
     * Update time spent on lesson
     */
    public function updateTimeSpent(Request $request, Course $course, Lesson $lesson)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'time_spent' => 'required|integer|min:1'
        ]);

        $progress = LessonProgress::firstOrCreate([
            'user_id' => Auth::id(),
            'lesson_id' => $lesson->id,
        ]);

        $progress->addTimeSpent($validated['time_spent']);

        return response()->json(['success' => true]);
    }
}
