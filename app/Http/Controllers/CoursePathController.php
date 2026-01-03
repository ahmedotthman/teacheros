<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PathNode;
use App\Models\Lesson;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CoursePathController extends Controller
{
    // ==========================================
    // ADMIN METHODS
    // ==========================================

    /**
     * Show the Drag-and-Drop Path Creator.
     */
    public function editPath(Course $course)
    {
        // Get all items currently in the path
        $existingNodes = $course->pathNodes()->orderBy('order_sequence')->with('nodeable')->get();

        // Get IDs of items already in path to exclude them from the "sidebar"
        $usedLessonIds = $existingNodes->where('nodeable_type', Lesson::class)->pluck('nodeable_id');
        $usedExamIds = $existingNodes->where('nodeable_type', Exam::class)->pluck('nodeable_id');

        // Get available items (items not yet in the path)
        $availableLessons = $course->chapters->flatMap->lessons->whereNotIn('id', $usedLessonIds);
        $availableExams = Exam::where('course_id', $course->id)->whereNotIn('id', $usedExamIds)->get();

        return view('admin.courses.path_builder', compact('course', 'existingNodes', 'availableLessons', 'availableExams'));
    }

    /**
     * Save the new order from the Drag-and-Drop interface.
     */
    public function storePath(Request $request, Course $course)
    {
        $items = $request->input('items', []); // Array of {id, type}

        DB::transaction(function () use ($course, $items) {
            // 1. Clear existing path (or you could update smartly, but delete/re-insert is safer for full reorders)
            $course->pathNodes()->delete();

            // 2. Insert new order
            foreach ($items as $index => $item) {
                $typeClass = $item['type'] === 'exam' ? Exam::class : Lesson::class;
                
                PathNode::create([
                    'course_id' => $course->id,
                    'nodeable_id' => $item['id'],
                    'nodeable_type' => $typeClass,
                    'order_sequence' => $index + 1
                ]);
            }
        });

        return response()->json(['status' => 'success', 'message' => 'Path updated successfully!']);
    }

    // ==========================================
    // STUDENT METHODS
    // ==========================================

    /**
     * The Physics Universe Map View.
     */
    public function showMap(Course $course)
    {
        // 1. Load the path
        $nodes = $course->pathNodes()
            ->with('nodeable')
            ->orderBy('order_sequence')
            ->get();

        // 2. Calculate User Progress
        // In a real app, you'd query a 'completions' table.
        // For now, we simulate finding the "current" node.
        
        $user = Auth::user();
        
        // This is where you'd check your completion logic. 
        // Logic: Find the first node that is NOT completed.
        $currentNodeId = null;
        $completedNodeIds = []; 

        // Mock logic: fetching completed lessons/exams from user relations
        // $completedNodeIds = $user->completedItems->pluck('id')->toArray(); 

        $nodes = $nodes->map(function ($node) use (&$currentNodeId, $completedNodeIds) {
            
            // Determine status based on completion data
            // For demo: Let's pretend the first 3 are done, 4th is active
            
            // $isCompleted = in_array($node->id, $completedNodeIds);
            
            // TEMP MOCK FOR DEMO:
            $isCompleted = $node->order_sequence < 4; 
            $isActive = $node->order_sequence === 4;
            $isLocked = $node->order_sequence > 4;

            $node->status = $isCompleted ? 'completed' : ($isActive ? 'active' : 'locked');
            
            // Generate the URL based on type
            if ($node->nodeable_type === Lesson::class) {
                $node->url = route('student.course.lesson', [$node->course_id, $node->nodeable_id]);
                $node->icon = 'fa-book-open'; // or specific based on lesson type
            } else {
                $node->url = route('student.exam.show', $node->nodeable_id);
                $node->icon = 'fa-trophy';
            }

            return $node;
        });

        return view('student.course.path_map', compact('course', 'nodes'));
    }
}