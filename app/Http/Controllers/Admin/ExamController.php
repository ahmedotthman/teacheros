<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Course;
use App\Models\Question;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    // --- LISTING & CREATION ---

    /**
     * Display a listing of exams.
     */
    public function index()
    {
        $exams = Exam::with('course')->latest()->paginate(15);
        return view('admin.exams.index', compact('exams'));
    }

    /**
     * Show the form for creating a new exam.
     */
    public function create()
    {
        return view('admin.exams.create', [
            'courses' => Course::select('id', 'title')->get()
        ]);
    }

    /**
     * Store a newly created exam with Moodle-like settings.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'duration_minutes' => 'required|integer|min:1',
            'pass_percentage' => 'required|integer|min:1|max:100',
            'timing.open' => 'nullable|date',
            'timing.close' => 'nullable|date|after_or_equal:timing.open',
            'security.seb_key' => 'nullable|string',
            'security.password' => 'nullable|string',
        ]);

        $settings = $this->buildExamSettings($request);

        Exam::create([
            'title' => $request->title,
            'course_id' => $request->course_id,
            'duration_minutes' => $request->duration_minutes,
            'pass_percentage' => $request->pass_percentage,
            'settings' => $settings 
        ]);

        return redirect()->route('admin.exams.index')->with('success', 'تم إنشاء الاختبار بنجاح.');
    }

    // --- VIEWING & EDITING (Resource Methods) ---

    /**
     * Display the specified exam. (Optional view, usually directs to edit or attempts list)
     */
    public function show(Exam $exam)
    {
        // Redirecting to the edit view for quick access to configuration
        return redirect()->route('admin.exams.edit', $exam);
    }

    /**
     * Show the form for editing the specified exam. (FIXES THE ERROR)
     */
    public function edit(Exam $exam)
{
    $courses = Course::select('id', 'title')->get();
    $exam->load('questions'); 
    // Load all questions for the sidebar (you might want to paginate this in a real app)
    $bankQuestions = \App\Models\Question::latest()->get(); 
    
    return view('admin.exams.edit', compact('exam', 'courses', 'bankQuestions'));
}


/**
     * Display a specific attempt detail for admin.
     */
    public function showAttempt(Exam $exam, ExamAttempt $attempt)
    {
        // Load relationships needed for the view
        $attempt->load('user');
        $exam->load('questions'); // Ensure questions are loaded

        return view('admin.exams.attempt', compact('exam', 'attempt'));
    }
    public function results(Exam $exam)
    {
        // Fetch attempts with user data
        $attempts = $exam->attempts()->with('user')->latest()->get();

        // Calculate simple statistics
        $stats = [
            'total_attempts' => $attempts->count(),
            'passed' => $attempts->where('status', 'passed')->count(),
            'avg_score' => $attempts->avg('score'),
            'highest_score' => $attempts->max('score')
        ];

        return view('admin.exams.results', compact('exam', 'attempts', 'stats'));
    }

    /**
     * Update the specified exam in storage.
     */
    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'duration_minutes' => 'required|integer|min:1',
            'pass_percentage' => 'required|integer|min:1|max:100',
            // Nested Settings Validation
            'timing.open' => 'nullable|date',
            'timing.close' => 'nullable|date|after_or_equal:timing.open',
            'security.seb_key' => 'nullable|string',
            'security.password' => 'nullable|string',
        ]);

        $settings = $this->buildExamSettings($request);

        $exam->update([
            'title' => $request->title,
            'course_id' => $request->course_id,
            'duration_minutes' => $request->duration_minutes,
            'pass_percentage' => $request->pass_percentage,
            'settings' => $settings 
        ]);

        return back()->with('success', 'تم تحديث إعدادات الاختبار بنجاح.');
    }

    /**
     * Remove the specified exam from storage.
     */
    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')->with('success', 'تم حذف الاختبار بنجاح.');
    }

    // --- QUESTION MANAGEMENT (Bank and Attachment) ---

    /**
     * Show the Question Bank Interface.
     */
    public function questionBank(Request $request)
    {
        $query = Question::query();
        if ($request->has('type')) { $query->where('type', $request->type); }
        $questions = $query->latest()->paginate(20);
        return view('admin.exams.bank', compact('questions'));
    }

    /**
     * SOPHISTICATED QUESTION STORE LOGIC
     * Handles file uploads, structured JSON options, and explanation/feedback.
     */
    public function storeQuestion(Request $request)
{
    $validated = $request->validate([
        'type' => ['required', Rule::in(['mcq', 'truefalse', 'short', 'essay'])],
        'question_text' => 'required|string|max:5000',
        'default_mark' => 'required|integer|min:1',
        'question_image' => 'nullable|image|max:5000',
        'explanation' => 'nullable|string|max:10000', // Validated here
    ]);

    $options = [];
    $questionImagePath = null;
    
    // --- 1. Handle File Uploads for Question ---
    if ($request->hasFile('question_image')) {
        $questionImagePath = $request->file('question_image')->store('question_images', 'public');
    }

    // --- 2. Process Options Based on Type ---
    if ($request->type === 'mcq') {
        $correctIndex = $request->input('correct_index');
        
        // Ensure options exist
        if (!$request->has('options_text')) {
             return back()->withInput()->withErrors(['options_text' => 'يجب إضافة خيارات للسؤال.']);
        }

        foreach ($request->input('options_text', []) as $index => $text) {
            $optionImagePath = null;
            if ($request->hasFile('options_image') && isset($request->file('options_image')[$index])) {
                $optionImagePath = $request->file('options_image')[$index]->store('option_images', 'public');
            }
            
            // Safe access to feedback array
            $feedbackArr = $request->input('options_feedback', []);
            $feedbackText = $feedbackArr[$index] ?? null;

            $options[] = [
                'text' => $text,
                'image_path' => $optionImagePath,
                'is_correct' => (int)$index === (int)$correctIndex,
                'feedback' => $feedbackText,
            ];
        }
        if (!isset($correctIndex)) {
                if ($questionImagePath) Storage::disk('public')->delete($questionImagePath);
                return back()->withInput()->withErrors(['correct_index' => 'يجب تحديد إجابة صحيحة واحدة على الأقل.']);
        }

    } elseif ($request->type === 'truefalse') {
        $request->validate(['truefalse_answer' => ['required', Rule::in(['true', 'false'])]]);
        $options = ['correct_value' => $request->truefalse_answer === 'true'];
        
    } elseif ($request->type === 'essay') {
            $request->validate(['essay_model_answer' => 'required']);
            $options = [
                'model_answer' => $request->essay_model_answer,
                'allow_upload' => $request->has('allow_file_upload')
            ];
    }
    
    // --- 3. Save to Database ---
    DB::beginTransaction();
    try {
        Question::create([
            'question_text' => $validated['question_text'],
            'type' => $validated['type'],
            'default_mark' => $validated['default_mark'],
            'question_image_path' => $questionImagePath,
            // FIX: Use null coalescing operator in case key is missing
            'explanation' => $validated['explanation'] ?? null, 
            'options' => $options,
        ]);

        DB::commit();
        return redirect()->route('admin.exams.bank')->with('success', 'تم حفظ السؤال بنجاح في بنك الأسئلة!');

    } catch (\Exception $e) {
        DB::rollBack();
        if ($questionImagePath) Storage::disk('public')->delete($questionImagePath);
        return back()->withInput()->with('error', 'فشل حفظ السؤال: ' . $e->getMessage());
    }
}

    /**
     * Attach a question from the bank to an existing exam.
     */
    public function attachQuestion(Request $request, Exam $exam)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'mark' => 'required|integer|min:1'
        ]);

        $exam->questions()->syncWithoutDetaching([
            $request->question_id => [
                'mark' => $request->mark,
                'order' => $exam->questions()->count() + 1
            ]
        ]);

        return back()->with('success', 'Question added to exam.');
    }

    // --- INTERNAL HELPERS ---

    /**
     * Builds the settings array from request data (Moodle-like structure).
     */
    protected function buildExamSettings(Request $request)
    {
         return [
            'timing' => [
                // Note: datetime-local input fields are compatible with null and date validation
                'open' => $request->input('timing.open'),
                'close' => $request->input('timing.close'),
                'limit' => (int)$request->input('duration_minutes'),
                'expire_action' => 'autosubmit'
            ],
            'security' => [
                'seb_key' => $request->input('security.seb_key'),
                'password' => $request->input('security.password'),
                'ip_filter' => $request->input('security.ip'),
            ],
            'behavior' => [
                'shuffle' => $request->has('behavior.shuffle'),
                'feedback' => 'deferred',
            ],
            'review' => [
                'show_correct' => $request->has('review.show_correct')
            ]
        ];
    }
}