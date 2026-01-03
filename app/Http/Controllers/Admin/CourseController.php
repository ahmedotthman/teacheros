<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File; // <-- FIX: Imported the File facade

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index()
    {
        $courses = Course::withCount('chapters')->latest()->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
        ]);

        // We don't generate the slug here because your Course Model boot() method handles it!
        $course = Course::create([
            'title' => $validated['title'],
            'level' => $validated['level'],
            'price' => $validated['price'],
            'teacher_id' => auth()->id(),
            'status' => 'draft',
        ]);

        return redirect()->route('admin.courses.curriculum', $course)
                            ->with('success', 'تم إنشاء المقرر بنجاح. ابدأ بناء المنهج!');
    }

    /**
     * Show the Course Curriculum Builder (Wizard).
     */
    public function curriculum(Course $course)
    {
        $course->load('chapters.lessons');
        
        // Load exams for the dropdown safely
        // We check if the relationship exists to prevent errors if exams table isn't fully linked
        $exams = method_exists($course, 'exams') 
            ? $course->exams()->select('id', 'title', 'duration_minutes')->get() 
            : collect([]);

        return view('admin.courses.wizard', compact('course', 'exams'));
    }

    /**
     * Update the course (General Settings & Thumbnail).
     */
    public function update(Request $request, Course $course)
    {
        // 1. Quick Status Update (e.g. from Publish button)
        // If the request ONLY has status (and token/method), handle it quickly
        if ($request->has('status') && !$request->has('title')) {
            $course->update(['status' => $request->status]);
            return back()->with('success', 'تم تحديث حالة المقرر.');
        }

        // 2. Full Update (Settings Form)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'thumbnail' => 'nullable|image|max:5120', // Increased limit to 5MB
        ]);

        // Handle Thumbnail Upload - FIX: Save directly to public path
        if ($request->hasFile('thumbnail')) {
            $publicSubdir = 'course_thumbnails';
            $fullPublicPath = public_path($publicSubdir);

            // Ensure the directory exists
            if (!File::exists($fullPublicPath)) {
                File::makeDirectory($fullPublicPath, 0755, true);
            }

            // Delete old thumbnail if it exists
            if ($course->thumbnail) {
                $oldPath = public_path($course->thumbnail);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            
            // Save new file using move() to force it into the public directory
            $fileName = $request->file('thumbnail')->hashName();
            $request->file('thumbnail')->move($fullPublicPath, $fileName);
            
            // Store path relative to public directory (e.g., 'course_thumbnails/...')
            $validated['thumbnail'] = $publicSubdir . '/' . $fileName;
        }

        $course->update($validated);

        return back()->with('success', 'تم تحديث إعدادات المقرر بنجاح.');
    }

    /**
     * Store a new Lesson.
     */
    public function storeLesson(Request $request, Course $course)
    {
        $validated = $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,pdf,quiz,assignment,exam',
            
            // Conditional validation
            'exam_id' => 'nullable|required_if:type,exam|exists:exams,id',
            'provider' => 'nullable|required_if:type,video|in:youtube,bunny,vimeo',
            'video_id' => 'nullable|required_if:type,video|string',
            'attachment' => 'nullable|required_if:type,pdf|file|mimes:pdf,doc,docx|max:10000',
            
            'duration_minutes' => 'nullable|integer|min:0',
        ]);

        $chapter = Chapter::findOrFail($validated['chapter_id']);
        
        $lessonData = $validated;
        
        // Handle booleans (checkboxes are missing from request if unchecked)
        $lessonData['required_to_pass'] = $request->has('required_to_pass'); 
        $lessonData['is_free'] = $request->has('is_free');

        if ($request->hasFile('attachment')) {
            // FIX: Save files directly to public path
            $publicSubdir = 'course_materials';
            $fullPublicPath = public_path($publicSubdir);
            
            if (!File::exists($fullPublicPath)) {
                File::makeDirectory($fullPublicPath, 0755, true);
            }
            
            $fileName = $request->file('attachment')->hashName();
            $request->file('attachment')->move($fullPublicPath, $fileName);
            
            $lessonData['attachment_url'] = $publicSubdir . '/' . $fileName;
        } else {
             $lessonData['attachment_url'] = null;
        }
        
        $lessonData['order'] = $chapter->lessons()->max('order') + 1;
        
        $chapter->lessons()->create($lessonData);

        return back()->with('success', 'تم إضافة الدرس بنجاح.');
    }

    /**
     * Update an existing Lesson.
     */
    public function updateLesson(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            
            'exam_id' => 'nullable|exists:exams,id',
            'provider' => 'nullable|in:youtube,bunny,vimeo',
            'video_id' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:0',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:10000', 
        ]);

        $data = [
            'title' => $validated['title'],
            
            // Only update specific fields based on type to keep DB clean
            'exam_id' => $request->type === 'exam' ? ($validated['exam_id'] ?? null) : null,
            'provider' => ($request->type === 'video') ? ($validated['provider'] ?? null) : null,
            'video_id' => ($request->type === 'video') ? ($validated['video_id'] ?? null) : null,
            
            'duration_minutes' => $validated['duration_minutes'] ?? 0,
            
            // Checkboxes
            'required_to_pass' => $request->has('required_to_pass'),
            'is_free' => $request->has('is_free'),
        ];

        if ($request->hasFile('attachment')) {
            // Delete old file using the direct public path
            if ($lesson->attachment_url) {
                $oldPath = public_path($lesson->attachment_url);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            
            $publicSubdir = 'course_materials';
            $fullPublicPath = public_path($publicSubdir);
            
            if (!File::exists($fullPublicPath)) {
                File::makeDirectory($fullPublicPath, 0755, true);
            }
            
            $fileName = $request->file('attachment')->hashName();
            $request->file('attachment')->move($fullPublicPath, $fileName);
            
            $data['attachment_url'] = $publicSubdir . '/' . $fileName;
        }

        $lesson->update($data);

        return back()->with('success', 'تم تحديث الدرس بنجاح.');
    }

    /**
     * Store a new Chapter.
     */
    public function storeChapter(Request $request, Course $course)
    {
        $validated = $request->validate(['title' => 'required|string|max:255']);
        
        $order = $course->chapters()->max('order') + 1;
        
        $course->chapters()->create([
            'title' => $validated['title'],
            'order' => $order
        ]);

        return back()->with('success', 'تم إضافة فصل جديد.');
    }

    /**
     * Delete a Chapter, along with all associated lessons and their files.
     */
    public function destroyChapter(Chapter $chapter)
    {
        // 1. Delete all associated lesson files first
        foreach ($chapter->lessons as $lesson) {
            if ($lesson->attachment_url) {
                $filePath = public_path($lesson->attachment_url);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }

        // 2. Delete the chapter (which should cascade delete lessons via DB constraints)
        $chapter->delete();
        
        return back()->with('success', 'تم حذف الوحدة وجميع الدروس المرتبطة بها بنجاح.');
    }


    /**
     * Delete a lesson.
     */
    public function destroyLesson(Lesson $lesson)
    {
        // FIX: Delete file using the direct public path
        if ($lesson->attachment_url) {
            $filePath = public_path($lesson->attachment_url);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
        
        $lesson->delete();
        
        return back()->with('success', 'تم حذف الدرس من المنهج.');
    }
}