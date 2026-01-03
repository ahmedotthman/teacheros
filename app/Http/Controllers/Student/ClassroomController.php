<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClassroomController extends Controller
{
    /**
     * Show the main course player (defaults to first lesson).
     */
    public function show(Course $course)
    {
        $this->authorizeEnrollment($course);
        
        // Load curriculum
        $course->load(['chapters.lessons' => function($q) {
            $q->orderBy('order');
        }]);

        // Get first lesson
        $currentLesson = $course->chapters->flatMap->lessons->first();
        
        return $this->renderPlayer($course, $currentLesson);
    }

    /**
     * Show a specific lesson.
     */
    public function lesson(Course $course, Lesson $lesson)
    {
        $this->authorizeEnrollment($course);

        // Load curriculum
        $course->load(['chapters.lessons' => function($q) {
            $q->orderBy('order');
        }]);

        return $this->renderPlayer($course, $lesson);
    }

    /**
     * Shared logic to render the view with locks and attempts data
     */
    private function renderPlayer(Course $course, ?Lesson $currentLesson)
    {
        $userId = Auth::id();
        $previousAttempt = null;

        // A. Get all completed lesson IDs for the current user
        $completedLessons = DB::table('lesson_user')
            ->where('user_id', $userId)
            ->pluck('lesson_id')
            ->toArray();
        
        // B. Calculate Locking Logic for Sidebar and Check current lesson access
        $isLocked = false;
        $allLessons = $course->chapters->flatMap->lessons;
        
        // Determine lock status for every lesson
        foreach($allLessons as $lessonItem) {
            
            // 1. Set lock status for display
            $lessonItem->is_locked = $isLocked;

            // 2. Check Gatekeeper Logic (only applies if the gate is not already passed)
            if ($lessonItem->required_to_pass && !$isLocked) {
                
                // Rely on the Lesson Model's isCompletedByUser() method, which handles both exams and non-exams.
                if (!$lessonItem->isCompletedByUser($userId)) {
                    $isLocked = true; // Lock everything after this gate
                }
            }
            
            // Map data for navigation/progress: check if ID is in the completed array
            // This flag is used primarily in the sidebar/map view, but useful context here.
            $lessonItem->is_completed = in_array($lessonItem->id, $completedLessons);
        }

        // 3. Prevent accessing currently locked lessons via URL
        if ($currentLesson && $currentLesson->is_locked) {
            // Check if this lesson is explicitly flagged as locked during the calculation above
            if ($currentLesson->is_locked) {
                 return redirect()->route('student.learn', $course)->with('error', 'هذا الدرس مغلق. يجب عليك اجتياز المتطلب السابق أولاً.');
            }
        }

        // 4. If current lesson is an Exam, fetch the specific attempt for display
        if ($currentLesson && $currentLesson->type === 'exam' && $currentLesson->exam_id) {
            $previousAttempt = ExamAttempt::where('exam_id', $currentLesson->exam_id)
                ->where('user_id', $userId)
                ->whereNotNull('submitted_at')
                ->latest()
                ->first();
        }
        
        // 5. Calculate Navigation (Next/Prev Lessons)
        $allLessonIds = $allLessons->pluck('id')->toArray();
        $currentIndex = array_search($currentLesson->id, $allLessonIds);
        
        $prevLesson = null;
        if ($currentIndex > 0) {
             $prevLesson = $allLessons[$currentIndex - 1];
        }

        $nextLesson = null;
        if ($currentIndex !== false && $currentIndex < count($allLessonIds) - 1) {
             $nextLesson = $allLessons[$currentIndex + 1];
        }
        
        return view('student.course.player', [
            'course' => $course,
            'currentLesson' => $currentLesson,
            'previousAttempt' => $previousAttempt,
            'completedLessons' => $completedLessons, // Passed to UI state management
            'prevLesson' => $prevLesson,
            'nextLesson' => $nextLesson
        ]);
    }

    private function authorizeEnrollment(Course $course)
    {
        if (!Auth::user()->enrolledCourses()->where('course_id', $course->id)->exists()) {
            abort(403, 'يجب عليك الاشتراك في هذا الكورس أولاً.');
        }
    }
}