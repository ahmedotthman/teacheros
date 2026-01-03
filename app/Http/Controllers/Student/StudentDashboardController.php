<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Coupon;
use App\Models\VodafoneNumber;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        // Get courses the student is actually enrolled in
        $enrolledCourses = Auth::user()->enrolledCourses()->with('teacher')->get();
        return view('student.dashboard', compact('enrolledCourses'));
    }
    
    /**
     * Sparks Lab View
     */
    public function sparks()
    {
        return view('student.sparks');
    }

    /**
     * The Main "Path" View.
     */
    public function browse(Request $request)
    {
        $user = Auth::user();
        $viewCourseId = $request->query('view_course');

        // Handle Single Course View (Learning Mode)
        if ($viewCourseId) {
            if (!$user) return redirect()->route('home');

            if (!$user->enrolledCourses->contains($viewCourseId)) {
                return redirect()->route('student.browse')->with('error', 'هذا الكورس مغلق! يجب شراؤه أولاً.');
            }
            
            $activeCourse = Course::with(['chapters.lessons' => function($q) {
                $q->orderBy('order', 'asc');
            }])->findOrFail($viewCourseId);

            $globalLock = false;

            foreach ($activeCourse->chapters as $chapter) {
                foreach ($chapter->lessons as $lesson) {
                    $lesson->is_locked = $globalLock;
                    if ($lesson->required_to_pass && !$globalLock) {
                        if (!$lesson->isCompletedByUser($user->id)) {
                            $globalLock = true;
                        }
                    }
                }
            }

            return view('student.browse', compact('activeCourse'));
        }

        // --- BROWSE MODE (Course Catalog) ---
        
        $query = Course::where('status', 'published')
            ->withCount('chapters');


 // STRICT STAGE FILTERING
        if ($user) {
            if ($user->stage_id) {
                // Show courses for this stage OR public courses (null)
                $query->where(function($q) use ($user) {
                    $q->where('stage_id', $user->stage_id)
                      ->orWhereNull('stage_id');
                });
            } else {
                // User has NO stage assigned => Show NOTHING (force them to pick a stage via teacher/admin)
                // Or maybe show only public courses? 
                // Requirement: "if he doesn't have any stage he shouldn't see anything"
                $query->whereRaw('1 = 0'); 
            }
        }

   
       
       
        // 2. Search Filter
        if ($request->has('search') && !empty($request->search)) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Execute Query
        $courses = $query->orderBy('id', 'asc')
            ->get()
            ->map(function($course) use ($user) {
                if ($user) {
                    $course->is_enrolled = $user->enrolledCourses->contains($course->id);
                } else {
                    $course->is_enrolled = false;
                }
                
                // Assign a random color theme for UI cards
                $course->theme = ['emerald', 'violet', 'amber', 'rose', 'cyan'][$course->id % 5];
                return $course;
            });

        return view('student.browse', compact('courses'));
    }

    /**
     * List all Teachers
     */
    public function teachers()
    {
        $teachers = User::where('role', 'teacher')
            ->withCount(['taughtCourses', 'followers'])
            ->get();
            
        return view('student.teachers.index', compact('teachers'));
    }
    
    /**
     * Update Student's Stage
     */
    public function updateStage(Request $request)
    {
        $request->validate([
            'stage_id' => 'required|exists:stages,id',
        ]);

        $user = Auth::user();
        $user->update(['stage_id' => $request->stage_id]);

        return back()->with('success', 'تم تحديث المرحلة الدراسية بنجاح.');
    }

    /**
     * Show Teacher Profile with Integrated Journey Map
     */
    public function showTeacher($id)
    {
        $teacher = User::findOrFail($id);

        if ($teacher->role !== 'teacher') {
            abort(404);
        }

        $user = Auth::user();

        // 1. Fetch courses with full hierarchy for the map (Journey Logic)
        $query = Course::where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->with(['chapters.lessons' => function($q) {
                $q->orderBy('order', 'asc');
            }])
            ->withCount('chapters');

        // Filter Teacher's courses by student stage as well
        if ($user && $user->stage_id) {
            $query->where(function($q) use ($user) {
                $q->where('stage_id', $user->stage_id)
                  ->orWhereNull('stage_id');
            });
        }

        $courses = $query->get()
            ->map(function($course) use ($user) {
                if ($user) {
                    $course->is_enrolled = $user->enrolledCourses->contains($course->id);
                } else {
                    $course->is_enrolled = false;
                }
                
                // Calculate locks for lessons within this course if enrolled
                if ($course->is_enrolled) {
                    $globalLock = false;
                    foreach ($course->chapters as $chapter) {
                        foreach ($chapter->lessons as $lesson) {
                            $lesson->is_locked = $globalLock;
                            if ($lesson->required_to_pass && !$globalLock) {
                                if (!$lesson->isCompletedByUser($user->id)) {
                                    $globalLock = true;
                                }
                            }
                        }
                    }
                }
                return $course;
            });

        // 2. Profile Stats Logic
        $isFollowing = false;
        if (Auth::check()) {
            $isFollowing = DB::table('follows')
                ->where('follower_id', Auth::id())
                ->where('following_id', $teacher->id)
                ->exists();
        }

        $totalStudents = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where('courses.teacher_id', $teacher->id)
            ->distinct('enrollments.user_id')
            ->count('enrollments.user_id');
            
        $teacher->loadCount(['taughtCourses', 'followers']);

        // Pass everything to the 'show' view
        return view('student.teachers.show', compact('teacher', 'isFollowing', 'totalStudents', 'courses'));
    }

    /**
     * Show Teacher's "Journey" (Map View of their courses) - KEPT FOR BACKWARD COMPATIBILITY IF NEEDED
     */
    public function teacherJourney($id)
    {
        return $this->showTeacher($id);
    }

    public function wallet()
    {
        $transactions = Auth::user()->transactions()->latest()->get();
        // Load user with numbers to show Teacher Name next to number
        $vodafoneNumbers = VodafoneNumber::with('user')->get();

        return view('student.wallet', compact('transactions', 'vodafoneNumbers'));
    }

    public function chargeWallet(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10',
            'receipt_number' => 'required|string',
            'screenshot' => 'nullable|image|max:5120',
            'vodafone_number_id' => 'required|exists:vodafone_numbers,id' // Validate selection
        ]);

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            $path = public_path('receipts');
            if (!File::exists($path)) File::makeDirectory($path, 0755, true);
            
            $file = $request->file('screenshot');
            $filename = 'receipt_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($path, $filename);
            $screenshotPath = 'receipts/' . $filename;
        }

        // Fetch the actual number string for display history if needed
        $vf = VodafoneNumber::find($request->vodafone_number_id);

        Auth::user()->transactions()->create([
            'amount' => $request->amount,
            'type' => 'deposit',
            'status' => 'pending', 
            'details' => json_encode([
                'method' => 'vodafone_cash',
                'receipt' => $request->receipt_number,
                'screenshot' => $screenshotPath,
                'vodafone_number_id' => $vf->id, // Important for teacher filtering
                'vodafone_number_display' => $vf->number // For display in history if ID deleted
            ])
        ]);

        return back()->with('success', 'تم إرسال طلب الشحن! سيتم إضافة الرصيد فور مراجعة الإدارة.');
    }

    public function enroll(Request $request, Course $course)
    {
        $user = Auth::user();

        // 1. Check if already enrolled
        if ($user->enrolledCourses->contains($course->id)) {
            return back()->with('info', 'أنت مشترك بالفعل في هذا الكورس.');
        }

        $finalPrice = $course->price;
        $couponUsed = null;

        // 2. Coupon Logic
        if ($request->filled('coupon_code')) {
            $code = strtoupper(trim($request->coupon_code));
            $coupon = DB::table('coupons')->where('code', $code)->first();

            if (!$coupon) {
                return back()->with('error', 'كود الكوبون غير صحيح.');
            }

            // COURSE SPECIFIC CHECK
            if ($coupon->course_id && $coupon->course_id != $course->id) {
                return back()->with('error', 'هذا الكوبون غير صالح لهذا الكورس.');
            }

            if ($coupon->status !== 'active') {
                return back()->with('error', 'هذا الكوبون غير نشط.');
            }

            if ($coupon->usage_count >= $coupon->usage_limit) {
                return back()->with('error', 'لقد تم استخدام هذا الكوبون بالكامل.');
            }

            if ($coupon->expires_at && now()->gt($coupon->expires_at)) {
                return back()->with('error', 'لقد انتهت صلاحية هذا الكوبون.');
            }

            // Apply Discount (100% assumed based on requirement, but using DB value)
            $discount = ($finalPrice * $coupon->discount_percentage) / 100;
            $finalPrice -= $discount;
            $finalPrice = max(0, $finalPrice); 
            $couponUsed = $coupon;
        }

        // 3. Balance Check (Only if price > 0)
        if ($finalPrice > 0) {
            if ($user->wallet_balance < $finalPrice) {
                return back()->with('error', 'رصيد المحفظة غير كافي. يرجى الشحن أولاً.');
            }
            // Deduct
            $user->wallet_balance -= $finalPrice;
            $user->save();
        }

        // 4. Update Coupon Usage
        if ($couponUsed) {
            DB::table('coupons')->where('id', $couponUsed->id)->increment('usage_count');
        }

        // 5. Create Enrollment
        DB::table('enrollments')->insert([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'progress' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'تم الاشتراك في الكورس بنجاح!');
    }
}