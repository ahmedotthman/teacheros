<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Course;

class LessonCompletionController extends Controller
{
    /**
     * Marks a lesson (non-exam) as complete and awards trophies.
     * Assumes a 'lesson_user' pivot table for completion tracking.
     */
    public function complete(Lesson $lesson)
    {
        $user = Auth::user();

        // 1. Check if the lesson is an EXAM type, which cannot be manually completed.
        if ($lesson->type === 'exam') {
            return response()->json(['success' => false, 'message' => 'Exam type cannot be manually completed. Must pass the exam.'], 400);
        }
        
        // 2. Check if already completed to prevent farming points
        // NOTE: We check the lesson_user pivot table.
        $alreadyCompleted = DB::table('lesson_user')
            ->where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->exists();

        if ($alreadyCompleted) {
            return response()->json(['success' => true, 'message' => 'Already completed']);
        }

        // 3. Process Completion and Trophy Awarding
        DB::transaction(function () use ($user, $lesson) {
            // Mark as complete in the lesson_user pivot table
            DB::table('lesson_user')->insert([
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Award Trophies (15 for Lesson) using the correct 'trophies' column
            // We use the Eloquent Model to update the column directly.
            $user->increment('trophies', 15);
            
            // Update Streak (Assuming checkDailyStreak exists on the User model)
            if (method_exists($user, 'checkDailyStreak')) {
                $user->checkDailyStreak();
            }
            
            // Note: If you have course progress calculation logic, it would go here.
            
        });

        // Return fresh user data (or just trophies if available) for UI update
        $newTrophies = $user->fresh()->trophies;

        return response()->json([
            'success' => true, 
            'message' => 'Lesson Completed! +15 Trophies', 
            'new_trophies' => $newTrophies,
            'trophy_award' => 15
        ]);
    }
}