<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Transaction;
use App\Models\Exam;
use App\Models\Question;
use App\Models\ExamAttempt;
use App\Models\Coupon; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Stage; 
use App\Models\VodafoneNumber;

class TeacherDashboardController extends Controller
{
    /**
     * Main Dashboard
     */
    public function index()
    {
        $teacher = Auth::user();
        
        // Stats
        $stats = [
            'total_courses' => Course::where('teacher_id', $teacher->id)->count(),
            'total_students' => DB::table('enrollments')
                ->join('courses', 'enrollments.course_id', '=', 'courses.id')
                ->where('courses.teacher_id', $teacher->id)
                ->distinct('enrollments.user_id')
                ->count('enrollments.user_id'),
            'total_earnings' => Transaction::where('type', 'purchase')
                ->whereIn('course_id', $teacher->taughtCourses->pluck('id'))
                ->sum('amount'),
            'followers' => DB::table('follows')->where('following_id', $teacher->id)->count(),
        ];

        // Recent Enrollments
        $recentEnrollments = DB::table('enrollments')
            ->join('users', 'enrollments.user_id', '=', 'users.id')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where('courses.teacher_id', $teacher->id)
            ->select('users.name', 'users.avatar', 'courses.title as course_title', 'enrollments.created_at')
            ->orderBy('enrollments.created_at', 'desc')
            ->limit(5)
            ->get();

        return view('teacher.dashboard', compact('stats', 'recentEnrollments'));
    }

    // --- COURSE MANAGEMENT ---

    public function courses()
    {
        $teacherId = Auth::id();
        $courses = Course::where('teacher_id', $teacherId)
            ->withCount(['students as enrollments_count', 'chapters'])
            ->latest()
            ->paginate(10);
            
        // PASS STAGES FOR CREATE MODAL
        $stages = Stage::where('teacher_id', $teacherId)->get();
            
        return view('teacher.courses', compact('courses', 'stages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
        ]);

        $course = Course::create([
            'title' => $validated['title'],
            'level' => $validated['level'],
            'price' => $validated['price'],
            'teacher_id' => Auth::id(),
            'status' => 'draft',
        ]);

        return redirect()->route('teacher.courses.curriculum', $course)
            ->with('success', 'تم إنشاء الدورة بنجاح. ابدأ بإضافة المحتوى!');
    }

    public function curriculum(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) abort(403);
        
        $course->load('chapters.lessons');
        $exams = $course->exams()->select('id', 'title')->get();
        
        // PASS STAGES FOR SETTINGS TAB
        $stages = Stage::where('teacher_id', Auth::id())->get();
        
        return view('teacher.courses.wizard', compact('course', 'exams', 'stages'));
    }


    public function updateCourse(Request $request, Course $course)
    {
        if ($course->teacher_id !== Auth::id()) abort(403);

        // Check if this is a full update (Settings Form) or just a status toggle (Launch Button)
        // The Settings form always includes 'title'.
        $isFullUpdate = $request->has('title');

        $rules = [
            'status' => 'required|in:draft,published,archived',
        ];

        if ($isFullUpdate) {
            $rules['title'] = 'required|string|max:255';
            $rules['level'] = 'required|string|max:100';
            $rules['price'] = 'required|numeric|min:0';
            $rules['stage_id'] = 'nullable|exists:stages,id'; // Add Validation
            $rules['description'] = 'nullable|string';
            $rules['thumbnail'] = 'nullable|image|max:5120';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withErrors($validator, 'update')->withInput();
        }

        $validated = $validator->validated();

       if ($request->hasFile('thumbnail')) {
            $publicSubdir = 'course_thumbnails';
            $fullPublicPath = public_path($publicSubdir);
            if (!File::exists($fullPublicPath)) File::makeDirectory($fullPublicPath, 0755, true);

            if ($course->thumbnail && File::exists(public_path($course->thumbnail))) {
                File::delete(public_path($course->thumbnail));
            }
            
            $fileName = $request->file('thumbnail')->hashName();
            $request->file('thumbnail')->move($fullPublicPath, $fileName);
            $validated['thumbnail'] = $publicSubdir . '/' . $fileName;
        }

        $course->update($validated);
        
        $message = !$isFullUpdate 
            ? ($request->status === 'published' ? 'تم نشر الدورة بنجاح!' : 'تم إخفاء الدورة.') 
            : 'تم تحديث إعدادات المقرر بنجاح.';

        return back()->with('success', $message);
    }

    /**
     * Delete the course and all associated files/data.
     */
    public function destroy(Course $course)
    {
        if ($course->teacher_id !== Auth::id()) abort(403);

        // 1. Delete Thumbnail
        if ($course->thumbnail && File::exists(public_path($course->thumbnail))) {
            File::delete(public_path($course->thumbnail));
        }

        // 2. Delete Course Content Files (Loops through chapters/lessons)
        foreach ($course->chapters as $chapter) {
            foreach ($chapter->lessons as $lesson) {
                // Delete Attachments (PDFs)
                if ($lesson->attachment_url && File::exists(public_path($lesson->attachment_url))) {
                    File::delete(public_path($lesson->attachment_url));
                }
                // Delete Uploaded Videos
                if ($lesson->provider === 'upload' && $lesson->video_id && File::exists(public_path($lesson->video_id))) {
                    File::delete(public_path($lesson->video_id));
                }
            }
        }

        // 3. Delete Record (Cascading deletes usually handle chapters/lessons/enrollments in DB)
        $course->delete();

        return redirect()->route('teacher.courses')
            ->with('success', 'تم حذف الكورس وجميع محتوياته بنجاح.');
    }

    public function storeChapter(Request $request, Course $course)
    {
        if ($course->teacher_id !== Auth::id()) abort(403);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator, 'storeChapter')->withInput();
        }

        $course->chapters()->create([
            'title' => $validator->validated()['title'],
            'order' => $course->chapters()->max('order') + 1
        ]);
        return back()->with('success', 'تم إضافة فصل جديد.');
    }

    public function destroyChapter(Chapter $chapter)
    {
        if ($chapter->course->teacher_id !== Auth::id()) abort(403);
        foreach ($chapter->lessons as $lesson) {
            if ($lesson->attachment_url && File::exists(public_path($lesson->attachment_url))) {
                File::delete(public_path($lesson->attachment_url));
            }
            // Delete local video if exists
            if ($lesson->provider === 'upload' && $lesson->video_id && File::exists(public_path($lesson->video_id))) {
                File::delete(public_path($lesson->video_id));
            }
        }
        $chapter->delete();
        return back()->with('success', 'تم حذف الوحدة.');
    }

    public function storeLesson(Request $request, Course $course)
    {
        if ($course->teacher_id !== Auth::id()) abort(403);
        
        $validator = Validator::make($request->all(), [
            'chapter_id' => 'required|exists:chapters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,pdf,exam',
            'duration_minutes' => 'nullable|integer|min:0',
            
            // Video Validation: Only enforced if type is 'video'
            'provider' => ['nullable', Rule::requiredIf($request->type === 'video')],
            'video_id' => [
                'nullable', 
                Rule::requiredIf(fn() => $request->type === 'video' && in_array($request->provider, ['youtube', 'vimeo', 'bunny']))
            ],
            'video_file' => [
                'nullable',
                Rule::requiredIf(fn() => $request->type === 'video' && $request->provider === 'upload'),
                'file', 'mimes:mp4,mov,avi,wmv,flv,mkv,webm', 'max:512000'
            ],

            // Exam Validation
            'exam_id' => ['nullable', Rule::requiredIf($request->type === 'exam'), 'exists:exams,id'],
            
            // PDF Validation
            'attachment' => ['nullable', Rule::requiredIf($request->type === 'pdf'), 'file', 'mimes:pdf', 'max:10000']
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator, 'storeLesson')->withInput();
        }

        $validated = $validator->validated();

        $chapter = Chapter::findOrFail($validated['chapter_id']);
        if ($chapter->course_id !== $course->id) abort(403);

        $data = [
            'chapter_id' => $validated['chapter_id'],
            'title' => $validated['title'],
            'type' => $validated['type'],
            'duration_minutes' => $validated['duration_minutes'] ?? 0,
            'required_to_pass' => $request->has('required_to_pass'),
            'is_free' => $request->has('is_free'),
            'order' => $chapter->lessons()->max('order') + 1,
        ];

        // Handle Video Logic
        if ($validated['type'] === 'video') {
            $data['provider'] = $validated['provider'];
            
            if ($validated['provider'] === 'upload') {
                if ($request->hasFile('video_file')) {
                    $publicSubdir = 'course_videos';
                    $fullPublicPath = public_path($publicSubdir);
                    if (!File::exists($fullPublicPath)) File::makeDirectory($fullPublicPath, 0755, true);
                    
                    $file = $request->file('video_file');
                    $fileName = 'vid_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $file->move($fullPublicPath, $fileName);
                    
                    $data['video_id'] = $publicSubdir . '/' . $fileName; 
                } else {
                    return back()->withInput()->withErrors(['video_file' => 'فشل رفع الفيديو. يرجى التأكد من حجم الملف والاتصال.'], 'storeLesson');
                }
            } elseif ($validated['provider'] === 'youtube') {
                $data['video_id'] = $this->extractYoutubeId($validated['video_id']);
            } else {
                $data['video_id'] = $validated['video_id'];
            }
        }

        // Handle Exam Logic
        if ($validated['type'] === 'exam') {
            $data['exam_id'] = $validated['exam_id'];
        }

        // Handle PDF/Attachment
        if ($request->hasFile('attachment')) {
            $publicSubdir = 'course_materials';
            $fullPublicPath = public_path($publicSubdir);
            if (!File::exists($fullPublicPath)) File::makeDirectory($fullPublicPath, 0755, true);
            $fileName = $request->file('attachment')->hashName();
            $request->file('attachment')->move($fullPublicPath, $fileName);
            $data['attachment_url'] = $publicSubdir . '/' . $fileName;
        }

        $chapter->lessons()->create($data);
        return back()->with('success', 'تم إضافة الدرس.');
    }

    public function updateLesson(Request $request, Lesson $lesson)
    {
        if ($lesson->chapter->course->teacher_id !== Auth::id()) abort(403);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'duration_minutes' => 'nullable|integer|min:0',
            
            // Video
            'provider' => 'nullable', 
            'video_id' => 'nullable', 
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,wmv,flv,mkv,webm|max:512000',
            
            // Exam
            'exam_id' => 'nullable|exists:exams,id',
            
            // PDF
            'attachment' => 'nullable|file|mimes:pdf|max:10000'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator, 'updateLesson')->withInput();
        }

        $validated = $validator->validated();

        $data = [
            'title' => $validated['title'],
            'duration_minutes' => $validated['duration_minutes'] ?? 0,
            'required_to_pass' => $request->has('required_to_pass'),
            'is_free' => $request->has('is_free'),
        ];

        // Only process video fields if the existing lesson IS a video
        if ($lesson->type === 'video') {
            $data['provider'] = $request->provider; // Allow updating provider
            
            if ($request->provider === 'upload') {
                if ($request->hasFile('video_file')) {
                    // Delete old video if it was local
                    if ($lesson->provider === 'upload' && $lesson->video_id && File::exists(public_path($lesson->video_id))) {
                        File::delete(public_path($lesson->video_id));
                    }
                    
                    $publicSubdir = 'course_videos';
                    $fullPublicPath = public_path($publicSubdir);
                    if (!File::exists($fullPublicPath)) File::makeDirectory($fullPublicPath, 0755, true);
                    
                    $fileName = 'vid_' . time() . '_' . Str::random(10) . '.' . $request->file('video_file')->getClientOriginalExtension();
                    $request->file('video_file')->move($fullPublicPath, $fileName);
                    $data['video_id'] = $publicSubdir . '/' . $fileName;
                }
            } elseif ($request->provider === 'youtube') {
                if (!empty($request->video_id)) {
                    $data['video_id'] = $this->extractYoutubeId($request->video_id);
                }
            } else {
                if (!empty($request->video_id)) {
                    $data['video_id'] = $request->video_id;
                }
            }
        } elseif ($lesson->type === 'exam') {
            $data['exam_id'] = $validated['exam_id'];
        }

        if ($request->hasFile('attachment')) {
            if ($lesson->attachment_url && File::exists(public_path($lesson->attachment_url))) {
                File::delete(public_path($lesson->attachment_url));
            }
            $publicSubdir = 'course_materials';
            $fullPublicPath = public_path($publicSubdir);
            if (!File::exists($fullPublicPath)) File::makeDirectory($fullPublicPath, 0755, true);
            $fileName = $request->file('attachment')->hashName();
            $request->file('attachment')->move($fullPublicPath, $fileName);
            $data['attachment_url'] = $publicSubdir . '/' . $fileName;
        }

        $lesson->update($data);
        return back()->with('success', 'تم تحديث الدرس.');
    }

    public function destroyLesson(Lesson $lesson)
    {
        if ($lesson->chapter->course->teacher_id !== Auth::id()) abort(403);
        
        if ($lesson->attachment_url && File::exists(public_path($lesson->attachment_url))) {
            File::delete(public_path($lesson->attachment_url));
        }
        
        if ($lesson->provider === 'upload' && $lesson->video_id && File::exists(public_path($lesson->video_id))) {
            File::delete(public_path($lesson->video_id));
        }

        $lesson->delete();
        return back()->with('success', 'تم حذف الدرس.');
    }

    // Helper for YouTube - Supports full URL, short URL, and IDs
    private function extractYoutubeId($url)
    {
        // If user already pasted just the ID (11 chars)
        if (preg_match('/^[\w-]{11}$/', $url)) {
            return $url;
        }

        // Regex for various YouTube formats
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
            return $match[1];
        }

        return $url; // Fallback
    }

    // --- STUDENT & WALLET MANAGEMENT ---

    public function students(Request $request)
    {
        $teacherId = Auth::id();
        $query = User::select('users.*')
            ->join('enrollments', 'users.id', '=', 'enrollments.user_id')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where('courses.teacher_id', $teacherId)
            ->distinct()
            ->with('stage'); // Eager load stage relationship

        if ($request->search) {
            $query->where('users.name', 'like', "%{$request->search}%");
        }
        $students = $query->paginate(15);
        
        // FIX: Fetch stages for the dropdown
        $stages = Stage::where('teacher_id', $teacherId)->get();

        return view('teacher.students', compact('students', 'stages'));
    }
    public function sendMoney(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
        ]);

        $teacher = Auth::user();
        $student = User::findOrFail($request->student_id);
        $amount = $request->amount;

        if ($teacher->wallet_balance < $amount) {
            return back()->with('error', 'رصيد محفظتك غير كافٍ لإتمام العملية.');
        }

        DB::transaction(function () use ($teacher, $student, $amount) {
            $teacher->decrement('wallet_balance', $amount);
            $teacher->transactions()->create([
                'amount' => -$amount,
                'type' => 'transfer_out',
                'status' => 'paid',
                'details' => json_encode(['to_student' => $student->id, 'name' => $student->name])
            ]);

            $student->increment('wallet_balance', $amount);
            $student->transactions()->create([
                'amount' => $amount,
                'type' => 'gift',
                'status' => 'paid',
                'details' => json_encode(['from_teacher' => $teacher->id, 'name' => $teacher->name])
            ]);
        });

        return back()->with('success', "تم إرسال {$amount}$ إلى الطالب {$student->name} بنجاح.");
    }

     // --- PROFILE & STAGES MANAGEMENT ---

    public function profile()
    {
        $user = Auth::user();
        $stages = Stage::where('teacher_id', $user->id)->get();
        // NEW: Fetch the teacher's Vodafone numbers
        $vodafoneNumbers = VodafoneNumber::where('user_id', $user->id)->get();

        return view('teacher.profile', compact('user', 'stages', 'vodafoneNumbers'));
    }

    public function storeStage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Stage::create([
            'teacher_id' => Auth::id(),
            'name' => $validated['name']
        ]);

        return back()->with('success', 'تم إضافة المرحلة بنجاح.');
    }

    public function destroyStage(Stage $stage)
    {
        if ($stage->teacher_id !== Auth::id()) abort(403);
        
        // You might want to unset the stage_id on courses/students before deleting,
        // or let database constraints (SET NULL) handle it.
        $stage->delete();
        
        return back()->with('success', 'تم حذف المرحلة.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        // ... (Profile update logic)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:8',
            'avatar' => 'nullable|image|max:5120',
            'cover_image' => 'nullable|image|max:5120',
            'bio' => 'nullable|string|max:1000'
        ]);

        if ($request->hasFile('avatar')) {
            $publicSubdir = 'avatars';
            $fullPublicPath = public_path($publicSubdir);
            if (!File::exists($fullPublicPath)) File::makeDirectory($fullPublicPath, 0755, true);
            if ($user->avatar && File::exists(public_path($user->avatar))) File::delete(public_path($user->avatar));
            $fileName = $request->file('avatar')->hashName();
            $request->file('avatar')->move($fullPublicPath, $fileName);
            $user->avatar = $publicSubdir . '/' . $fileName;
        }

        if ($request->hasFile('cover_image')) {
            $publicSubdir = 'covers';
            $fullPublicPath = public_path($publicSubdir);
            if (!File::exists($fullPublicPath)) File::makeDirectory($fullPublicPath, 0755, true);
            if ($user->cover_image && File::exists(public_path($user->cover_image))) File::delete(public_path($user->cover_image));
            $fileName = $request->file('cover_image')->hashName();
            $request->file('cover_image')->move($fullPublicPath, $fileName);
            $user->cover_image = $publicSubdir . '/' . $fileName;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if ($request->filled('password')) $user->password = Hash::make($validated['password']);
        if (isset($validated['bio'])) $user->bio = $validated['bio'];
        
        $user->save();

        return back()->with('success', 'تم تحديث الملف الشخصي بنجاح.');
    }

    // --- VODAFONE CASH MANAGEMENT (NEW METHODS) ---

    public function storeVodafoneNumber(Request $request)
    {
        $request->validate([
            'number' => 'required|string|regex:/^01[0125][0-9]{8}$/'
        ]);

        VodafoneNumber::create([
            'user_id' => Auth::id(),
            'number' => $request->number
        ]);

        return back()->with('success', 'تم إضافة الرقم بنجاح.');
    }

    public function destroyVodafoneNumber($id)
    {
        $number = VodafoneNumber::findOrFail($id);
        
        // Ensure the teacher owns this number
        if ($number->user_id !== Auth::id()) {
            abort(403);
        }

        $number->delete();

        return back()->with('success', 'تم حذف الرقم.');
    }

    // --- TRANSACTION REQUESTS MANAGEMENT ---

    public function transactions()
    {
        $teacherId = Auth::id();
        
        // 1. Get IDs of all Vodafone numbers owned by this teacher
        $teacherNumberIds = VodafoneNumber::where('user_id', $teacherId)->pluck('id')->toArray();

        // 2. Fetch pending deposits targeting these numbers
        $requests = Transaction::where('type', 'deposit')
            ->where('status', 'pending')
            ->with('user')
            ->get()
            ->filter(function($txn) use ($teacherNumberIds) {
                // FIXED: Handle details as either string or array (due to model casting)
                $details = $txn->details;
                if (is_string($details)) {
                    $details = json_decode($details, true);
                }
                
                // Ensure array for checking
                if (!is_array($details)) {
                    return false;
                }

                return isset($details['vodafone_number_id']) && in_array($details['vodafone_number_id'], $teacherNumberIds);
            });

        return view('teacher.transactions', compact('requests'));
    }

    // --- EXAM MANAGEMENT & QUESTION BANK ---

    public function exams()
    {
        $teacherId = Auth::id();
        $exams = Exam::whereHas('course', function($q) use ($teacherId) {
            $q->where('teacher_id', $teacherId);
        })
        ->with('course:id,title')
        ->withCount('questions')
        ->latest()
        ->paginate(15);

        $courses = Course::where('teacher_id', $teacherId)->select('id', 'title')->get();

        return view('teacher.exams.index', compact('exams', 'courses'));
    }

    public function createExam()
    {
        $courses = Course::where('teacher_id', Auth::id())->select('id', 'title')->get();
        return view('teacher.exams.create', compact('courses'));
    }

    public function storeExam(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'duration_minutes' => 'required|integer|min:0', // Allows 0 for unlimited time
            'pass_percentage' => 'required|integer|min:0|max:100',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        if ($course->teacher_id !== Auth::id()) abort(403);

        $exam = Exam::create([
            'course_id' => $validated['course_id'],
            'title' => $validated['title'],
            'duration_minutes' => $validated['duration_minutes'],
            'pass_percentage' => $validated['pass_percentage'],
            'settings' => [] 
        ]);

        return redirect()->route('teacher.exams.edit', $exam)
            ->with('success', 'تم إنشاء الامتحان. ابدأ بإضافة الأسئلة!');
    }

   public function editExam(Exam $exam)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);
        
        $exam->load('questions');
        $teacherId = Auth::id();
        
        // Pass courses to the view for the sidebar settings
        $courses = Course::where('teacher_id', $teacherId)->select('id', 'title')->get();

        $bankQuestions = Question::whereHas('course', function($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->latest()
            ->get();

        return view('teacher.exams.builder', compact('exam', 'bankQuestions', 'courses'));
    }

    public function updateExam(Request $request, Exam $exam)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
            'pass_percentage' => 'required|integer|min:0|max:100',
        ]);

        $exam->update($validated);
        return back()->with('success', 'تم تحديث إعدادات الامتحان.');
    }

    public function destroyExam(Exam $exam)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);
        $exam->delete();
        return back()->with('success', 'تم حذف الامتحان.');
    }

    public function storeQuestion(Request $request, Exam $exam)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:mcq,truefalse,short,essay',
            'mark' => 'required|integer|min:1',
            'question_image' => 'nullable|image|max:2048', // 2MB Max
            'options_image.*' => 'nullable|image|max:2048',
            'hint' => 'nullable|string',
            'explanation' => 'nullable|string',
        ]);

        // 1. Handle Question Image
        $questionImagePath = null;
        if ($request->hasFile('question_image')) {
            $path = public_path('question_images');
            if (!File::exists($path)) File::makeDirectory($path, 0755, true);
            
            $file = $request->file('question_image');
            $filename = 'q_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $filename);
            $questionImagePath = 'question_images/' . $filename;
        }

        // 2. Process Options & Option Images
        $options = null;
        if ($request->type === 'mcq') {
            $rawOptions = [];
            if ($request->has('options_text') && is_array($request->input('options_text'))) {
                foreach($request->input('options_text') as $idx => $text) {
                    
                    $optData = [
                        'text' => $text,
                        'is_correct' => ((int)$request->input('correct_index') === $idx),
                        'image' => null // Default null
                    ];

                    // Check for option image at this specific index
                    if ($request->hasFile("options_image.$idx")) {
                        $optPath = public_path('option_images');
                        if (!File::exists($optPath)) File::makeDirectory($optPath, 0755, true);

                        $optFile = $request->file("options_image.$idx");
                        $optFilename = 'opt_' . time() . '_' . $idx . '_' . Str::random(8) . '.' . $optFile->getClientOriginalExtension();
                        $optFile->move($optPath, $optFilename);
                        
                        $optData['image'] = 'option_images/' . $optFilename;
                    }

                    $rawOptions[] = $optData;
                }
            }
            $options = $rawOptions;
        } elseif ($request->type === 'truefalse') {
            $options = [
                'correct_value' => filter_var($request->input('truefalse_answer'), FILTER_VALIDATE_BOOLEAN)
            ];
        } elseif ($request->type === 'essay') {
             $options = ['model_answer' => $request->input('essay_model_answer')];
        }

        // Use manual assignment to ensure 'hint' is saved even if missing from $fillable
        $question = new Question();
        $question->course_id = $exam->course_id;
        $question->question_text = $validated['question_text'];
        $question->type = $validated['type'];
        $question->default_mark = $validated['mark'];
        $question->question_image_path = $questionImagePath;
        $question->hint = $request->hint;
        $question->explanation = $request->input('explanation');
        $question->options = $options;
        $question->save();

        $order = $exam->questions()->max('order') + 1;
        $exam->questions()->attach($question->id, ['order' => $order, 'mark' => $validated['mark']]);

        return back()->with('success', 'تم إضافة السؤال بنجاح.');
    }
    
    public function updateQuestion(Request $request, Exam $exam, Question $question)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);
        
        // Ensure question belongs to course (or teacher logic depending on bank sharing)
        // For simplicity, we ensure course matches or teacher matches
        if ($question->course_id !== $exam->course_id) {
            // If editing a shared bank question, creating a clone might be better, 
            // but for now let's assume direct edit allowed if owned
            if($question->course->teacher_id !== Auth::id()) abort(403);
        }

        $validated = $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:mcq,truefalse,short,essay',
            'mark' => 'required|integer|min:1',
            'question_image' => 'nullable|image|max:2048',
            'options_image.*' => 'nullable|image|max:2048',
            'hint' => 'nullable|string',
            'explanation' => 'nullable|string',
        ]);

        // 1. Handle Question Image Update
        $questionImagePath = $question->question_image_path;
        if ($request->hasFile('question_image')) {
            // Delete old image
            if ($questionImagePath && File::exists(public_path($questionImagePath))) {
                File::delete(public_path($questionImagePath));
            }
            
            $path = public_path('question_images');
            if (!File::exists($path)) File::makeDirectory($path, 0755, true);
            
            $file = $request->file('question_image');
            $filename = 'q_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $filename);
            $questionImagePath = 'question_images/' . $filename;
        }

        // 2. Process Options Update
        $options = null;
        if ($request->type === 'mcq') {
            $rawOptions = [];
            $existingOptions = $question->options; // To keep existing images if not replaced

            if ($request->has('options_text') && is_array($request->input('options_text'))) {
                foreach($request->input('options_text') as $idx => $text) {
                    
                    $optData = [
                        'text' => $text,
                        'is_correct' => ((int)$request->input('correct_index') === $idx),
                        'image' => isset($existingOptions[$idx]['image']) ? $existingOptions[$idx]['image'] : null
                    ];

                    // Check for NEW option image
                    if ($request->hasFile("options_image.$idx")) {
                        // Delete old if exists
                        if ($optData['image'] && File::exists(public_path($optData['image']))) {
                            File::delete(public_path($optData['image']));
                        }

                        $optPath = public_path('option_images');
                        if (!File::exists($optPath)) File::makeDirectory($optPath, 0755, true);

                        $optFile = $request->file("options_image.$idx");
                        $optFilename = 'opt_' . time() . '_' . $idx . '_' . Str::random(8) . '.' . $optFile->getClientOriginalExtension();
                        $optFile->move($optPath, $optFilename);
                        
                        $optData['image'] = 'option_images/' . $optFilename;
                    }

                    $rawOptions[] = $optData;
                }
            }
            $options = $rawOptions;
        } elseif ($request->type === 'truefalse') {
            $options = [
                'correct_value' => filter_var($request->input('truefalse_answer'), FILTER_VALIDATE_BOOLEAN)
            ];
        } elseif ($request->type === 'essay') {
             $options = ['model_answer' => $request->input('essay_model_answer')];
        }

        // Explicit assignment update to ensure hint and other fields are saved regardless of $fillable
        $question->question_text = $validated['question_text'];
        $question->type = $validated['type'];
        $question->default_mark = $validated['mark'];
        $question->question_image_path = $questionImagePath;
        $question->hint = $request->hint;
        $question->explanation = $request->input('explanation');
        $question->options = $options;
        $question->save();

        // Update Pivot Mark on this exam
        $exam->questions()->updateExistingPivot($question->id, ['mark' => $validated['mark']]);

        return back()->with('success', 'تم تعديل السؤال بنجاح.');
    }
    public function detachQuestion(Exam $exam, Question $question)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);
        $exam->questions()->detach($question->id);
        return back()->with('success', 'تم إزالة السؤال من الامتحان.');
    }

    public function attachQuestion(Request $request, Exam $exam)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);
        
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'mark' => 'required|integer|min:1'
        ]);

        $question = Question::findOrFail($request->question_id);
        if (!$question->course || $question->course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized question access.');
        }
        
        $order = $exam->questions()->max('order') + 1;
        $exam->questions()->attach($request->question_id, ['order' => $order, 'mark' => $request->mark]);

        return back()->with('success', 'تم إضافة السؤال من البنك.');
    }

    public function results(Exam $exam)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);

        $attempts = $exam->attempts()->with('user')->latest()->get();
        
        $stats = [
            'total_attempts' => $attempts->count(),
            'passed' => $attempts->where('status', 'passed')->count(),
            'avg_score' => $attempts->avg('score') ?? 0,
            'highest_score' => $attempts->max('score') ?? 0
        ];

        return view('teacher.exams.results', compact('exam', 'attempts', 'stats'));
    }

    public function showAttempt(Exam $exam, ExamAttempt $attempt)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);
        if ($attempt->exam_id !== $exam->id) abort(404);

        return view('teacher.exams.attempt', compact('exam', 'attempt'));
    }
    
    /**
     * ALLOW Retake (Flags the attempt instead of deleting it)
     */
    public function allowRetake(Exam $exam, ExamAttempt $attempt)
    {
        if ($exam->course->teacher_id !== Auth::id()) abort(403);
        if ($attempt->exam_id !== $exam->id) abort(404);

        // Flag the attempt as allowing a retake
        // This keeps the history in the results list but allows the student to start new.
        $attempt->update(['allow_retake' => true]);

        return back()->with('success', 'تم السماح للطالب بإعادة الامتحان، مع الاحتفاظ بالسجل الحالي.');
    }


    public function questionBank(Request $request)
    {
        $teacherId = Auth::id();
        $questions = Question::whereHas('course', function($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->latest()
            ->paginate(20);

        $courses = Course::where('teacher_id', $teacherId)->select('id', 'title')->get();

        return view('teacher.exams.bank', compact('questions', 'courses'));
    }
    
    public function storeBankQuestion(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'question_text' => 'required|string',
            'type' => 'required|in:mcq,truefalse,short,essay',
            'default_mark' => 'required|integer|min:1',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        if ($course->teacher_id !== Auth::id()) abort(403);

        $options = null;
        if ($request->type === 'mcq') {
            $rawOptions = [];
            if ($request->has('options_text')) {
                foreach($request->input('options_text') as $idx => $text) {
                    $rawOptions[] = [
                        'text' => $text,
                        'is_correct' => ((int)$request->input('correct_index') === $idx)
                    ];
                }
            }
            $options = $rawOptions;
        } elseif ($request->type === 'truefalse') {
            $options = [
                'correct_value' => filter_var($request->input('truefalse_answer'), FILTER_VALIDATE_BOOLEAN)
            ];
        } elseif ($request->type === 'essay') {
             $options = ['model_answer' => $request->input('essay_model_answer')];
        }

        Question::create([
            'course_id' => $validated['course_id'],
            'question_text' => $validated['question_text'],
            'type' => $validated['type'],
            'default_mark' => $validated['default_mark'],
            'explanation' => $request->input('explanation'),
            'options' => $options
        ]);

        return back()->with('success', 'تم إضافة السؤال إلى البنك بنجاح.');
    }
    
    public function updateBankQuestion(Request $request, Question $question)
    {
        // 1. Verify Ownership: Ensure the question belongs to a course taught by this teacher
        // We load the course relationship to check teacher_id
        if (!$question->course || $question->course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Validate
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'question_text' => 'required|string',
            'default_mark' => 'required|integer|min:1',
            'explanation' => 'nullable|string'
        ]);

        // 3. Verify target course ownership (if changed)
        $newCourse = Course::findOrFail($validated['course_id']);
        if ($newCourse->teacher_id !== Auth::id()) abort(403);

        // 4. Process Options
        $options = null;
        if ($question->type === 'mcq') {
            $rawOptions = [];
            if ($request->has('options_text') && is_array($request->input('options_text'))) {
                foreach($request->input('options_text') as $idx => $text) {
                    $rawOptions[] = [
                        'text' => $text,
                        'is_correct' => ((int)$request->input('correct_index') === $idx)
                    ];
                }
            }
            $options = $rawOptions;
        } elseif ($question->type === 'truefalse') {
            $options = [
                'correct_value' => filter_var($request->input('truefalse_answer'), FILTER_VALIDATE_BOOLEAN)
            ];
        } elseif ($question->type === 'essay') {
             $options = ['model_answer' => $request->input('essay_model_answer')];
        }

        // 5. Update
        $question->update([
            'course_id' => $validated['course_id'],
            'question_text' => $validated['question_text'],
            'default_mark' => $validated['default_mark'],
            'explanation' => $validated['explanation'],
            'options' => $options
        ]);

        return back()->with('success', 'تم تحديث السؤال بنجاح.');
    }

    public function destroyBankQuestion(Question $question)
    {
        // Verify Ownership
        if (!$question->course || $question->course->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete (Cascade will handle exam_question pivot table)
        $question->delete();

        return back()->with('success', 'تم حذف السؤال من البنك.');
    }
    
    public function publicProfile($id)
    {
        $teacher = User::where('role', 'teacher')->findOrFail($id);
        $courses = Course::where('teacher_id', $teacher->id)->where('status', 'published')->get();
        // ... (public profile logic)
        $isFollowing = Auth::check() ? DB::table('follows')->where('follower_id', Auth::id())->where('following_id', $id)->exists() : false;
        $stats = [
            'students' => DB::table('enrollments')->join('courses', 'enrollments.course_id', '=', 'courses.id')->where('courses.teacher_id', $teacher->id)->distinct('enrollments.user_id')->count('enrollments.user_id'),
            'courses' => $courses->count(),
            'followers' => DB::table('follows')->where('following_id', $id)->count(),
        ];
        return view('student.teacher.profile', compact('teacher', 'courses', 'isFollowing', 'stats'));
    }
    
    
    // NEW: Approve Transaction
    public function approveRequest(Transaction $transaction)
    {
        // 1. Authorization: Verify the transaction target number belongs to this teacher
        $details = $transaction->details;
        if (is_string($details)) $details = json_decode($details, true);
        
        $vfId = $details['vodafone_number_id'] ?? null;
        $vfNumber = VodafoneNumber::find($vfId);

        // Security check: teacher must own the vodafone number this was sent to
        if (!$vfNumber || $vfNumber->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Request already processed.');
        }

        // 2. Process: Update Status & Add Balance
        DB::transaction(function() use ($transaction) {
            $transaction->update(['status' => 'paid']);
            // Add balance to student
            $transaction->user->increment('wallet_balance', $transaction->amount);
        });

        return back()->with('success', 'تم قبول الطلب وإضافة الرصيد للطالب.');
    }

    // NEW: Reject Transaction
    public function rejectRequest(Transaction $transaction)
    {
        // 1. Authorization
        $details = $transaction->details;
        if (is_string($details)) $details = json_decode($details, true);
        
        $vfId = $details['vodafone_number_id'] ?? null;
        $vfNumber = VodafoneNumber::find($vfId);

        if (!$vfNumber || $vfNumber->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Request already processed.');
        }

        // 2. Process: Update Status to Rejected
        $transaction->update(['status' => 'rejected']);

        return back()->with('success', 'تم رفض الطلب.');
    }

    public function toggleFollow($id)
    {
        $teacher = User::findOrFail($id);
        $studentId = Auth::id();
        $exists = DB::table('follows')->where('follower_id', $studentId)->where('following_id', $teacher->id)->exists();

        if ($exists) {
            DB::table('follows')->where('follower_id', $studentId)->where('following_id', $teacher->id)->delete();
            return back()->with('success', 'تم إلغاء المتابعة.');
        } else {
            DB::table('follows')->insert([
                'follower_id' => $studentId, 'following_id' => $teacher->id,
                'created_at' => now(), 'updated_at' => now()
            ]);
            return back()->with('success', 'تم متابعة المعلم بنجاح!');
        }
    }
}