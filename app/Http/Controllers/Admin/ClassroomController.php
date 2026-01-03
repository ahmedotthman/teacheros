<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    public function show(Course $course)
    {
        $this->authorizeEnrollment($course);

        // Load the full curriculum
        $course->load(['chapters.lessons' => function($q) {
            $q->orderBy('order');
        }]);

        // Find the first lesson to display by default
        $firstLesson = $course->chapters->first()?->lessons->first();

        return view('student.course.player', compact('course', 'firstLesson'));
    }

    public function lesson(Course $course, Lesson $lesson)
    {
        $this->authorizeEnrollment($course);
        
        $course->load(['chapters.lessons']);

        return view('student.course.player', [
            'course' => $course,
            'currentLesson' => $lesson
        ]);
    }

    private function authorizeEnrollment(Course $course)
    {
        if (!Auth::user()->enrolledCourses()->where('course_id', $course->id)->exists()) {
            abort(403, 'يجب عليك الاشتراك في هذا الكورس أولاً.');
        }
    }
}