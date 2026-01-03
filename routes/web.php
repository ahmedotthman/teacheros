<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentStatsController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\CoursePathController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\ClassroomController;
use App\Http\Controllers\Student\BattleController;
use App\Http\Controllers\Student\LessonCompletionController;
use App\Http\Controllers\Student\LeaderboardController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Admin\TeacherManagementController;
use App\Http\Controllers\Teacher\CouponController;
// FIX: Import the ProfileController (Standard in Laravel Breeze)
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [StudentDashboardController::class, 'browse'])->name('home');

// === FIX: General Dashboard Redirection ===
// This route handles the default redirect from Laravel's auth system (e.g., after registration)
// It directs the user to their specific dashboard based on their role.
Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('home');
    }

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'teacher':
            return redirect()->route('teacher.dashboard');
        default:
            return redirect()->route('student.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');


// --- ADMIN PANEL ROUTES ---
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('teachers', TeacherManagementController::class);
    Route::post('teachers/{teacher}/verify', [TeacherManagementController::class, 'verify'])->name('teachers.verify');
    // Courses
    Route::resource('courses', CourseController::class);
    Route::get('courses/{course}/curriculum', [CourseController::class, 'curriculum'])->name('courses.curriculum');
    Route::post('courses/{course}/chapter', [CourseController::class, 'storeChapter'])->name('courses.chapter.store');
    // FIX: Add route for deleting a chapter
    Route::delete('chapters/{chapter}', [CourseController::class, 'destroyChapter'])->name('chapters.destroy');
    Route::post('courses/{course}/lesson', [CourseController::class, 'storeLesson'])->name('courses.lesson.store');
    Route::put('lessons/{lesson}', [CourseController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('lessons/{lesson}', [CourseController::class, 'destroyLesson'])->name('lessons.destroy');
    
    // Course Path
    Route::get('courses/{course}/path', [CoursePathController::class, 'editPath'])->name('courses.path');
    Route::post('courses/{course}/path', [CoursePathController::class, 'storePath'])->name('courses.path.store');

    // Exams
    Route::resource('exams', ExamController::class);
    Route::get('question-bank', [ExamController::class, 'questionBank'])->name('exams.bank');
    Route::get('exams/{exam}/results', [ExamController::class, 'results'])->name('exams.results'); 
    Route::get('exams/{exam}/attempt/{attempt}', [ExamController::class, 'showAttempt'])->name('exams.attempt');
    Route::post('questions', [ExamController::class, 'storeQuestion'])->name('questions.store'); 
    Route::post('exams/{exam}/attach', [ExamController::class, 'attachQuestion'])->name('exams.attach');
    
    // --- STUDENTS MANAGEMENT ---
    // Standard CRUD (Index, Show, Edit, Update, Destroy)
    Route::resource('students', StudentController::class);
    
    // Custom Actions
    Route::post('students/{student}/ban', [StudentController::class, 'toggleBan'])->name('students.ban');
    
    // Student Stats (Gamification & Wallet)
    Route::get('students-stats', [StudentStatsController::class, 'index'])->name('students.stats.index');
    Route::put('students-stats/{student}', [StudentStatsController::class, 'update'])->name('students.stats.update');

    // Finance & Reports
    Route::get('finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::post('finance/coupons', [FinanceController::class, 'storeCoupon'])->name('finance.coupon.store');
    Route::post('finance/generate', [FinanceController::class, 'bulkGenerate'])->name('finance.generate');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::post('/auth/google/callback', [GoogleAuthController::class, 'handleCallback']);


// --- TEACHER DASHBOARD ROUTES ---
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    
     // --- STAGE MANAGEMENT ROUTES ---
    Route::post('/stages', [TeacherDashboardController::class, 'storeStage'])->name('stages.store');
    Route::delete('/stages/{stage}', [TeacherDashboardController::class, 'destroyStage'])->name('stages.destroy');
    Route::put('/students/{student}/stage', [TeacherDashboardController::class, 'updateStudentStage'])->name('students.update_stage');

    // Course Management
    Route::get('/courses', [TeacherDashboardController::class, 'courses'])->name('courses');
    // Added the store route here
    Route::post('/courses', [TeacherDashboardController::class, 'store'])->name('courses.store');
    
    // --- Exam Management Routes ---
    Route::get('/exams', [TeacherDashboardController::class, 'exams'])->name('exams.index');
    Route::get('/exams/create', [TeacherDashboardController::class, 'createExam'])->name('exams.create');
    Route::post('/exams', [TeacherDashboardController::class, 'storeExam'])->name('exams.store');
    Route::get('/exams/{exam}/edit', [TeacherDashboardController::class, 'editExam'])->name('exams.edit');
    Route::put('/exams/{exam}', [TeacherDashboardController::class, 'updateExam'])->name('exams.update');
    Route::delete('/exams/{exam}', [TeacherDashboardController::class, 'destroyExam'])->name('exams.destroy');

    // --- Question Management Routes ---
    Route::get('/question-bank', [TeacherDashboardController::class, 'questionBank'])->name('exams.bank');
    Route::post('/question-bank', [TeacherDashboardController::class, 'storeBankQuestion'])->name('exams.bank.store'); // For adding directly to bank
    Route::post('/exams/{exam}/questions', [TeacherDashboardController::class, 'storeQuestion'])->name('exams.questions.store');
    
    // FIX: Added the missing update route for questions
    Route::put('/exams/{exam}/questions/{question}', [TeacherDashboardController::class, 'updateQuestion'])->name('exams.questions.update');
    Route::delete('/exams/{exam}/questions/{question}', [TeacherDashboardController::class, 'detachQuestion'])->name('exams.questions.detach');
    
     // NEW: Allow Retake Route
    Route::post('/exams/{exam}/attempt/{attempt}/retake', [TeacherDashboardController::class, 'allowRetake'])->name('exams.retake');
    // NEW: Transaction Requests
    Route::get('/transactions', [TeacherDashboardController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{transaction}/approve', [TeacherDashboardController::class, 'approveRequest'])->name('transactions.approve');
    Route::post('/transactions/{transaction}/reject', [TeacherDashboardController::class, 'rejectRequest'])->name('transactions.reject');
    
    
    // NEW: Vodafone Cash Management (Add these lines)
    Route::post('/vodafone-cash', [TeacherDashboardController::class, 'storeVodafoneNumber'])->name('vodafone-cash.store');
    Route::delete('/vodafone-cash/{id}', [TeacherDashboardController::class, 'destroyVodafoneNumber'])->name('vodafone-cash.destroy');

    
    Route::post('/exams/{exam}/attach', [TeacherDashboardController::class, 'attachQuestion'])->name('exams.attach');
    Route::put('/question-bank/{question}', [TeacherDashboardController::class, 'updateBankQuestion'])->name('exams.bank.update');
    Route::delete('/question-bank/{question}', [TeacherDashboardController::class, 'destroyBankQuestion'])->name('exams.bank.destroy');

    // --- Results Routes ---
    Route::get('/exams/{exam}/results', [TeacherDashboardController::class, 'results'])->name('exams.results');
    Route::get('/exams/{exam}/attempt/{attempt}', [TeacherDashboardController::class, 'showAttempt'])->name('exams.attempt');
    
    // View the Wizard
    Route::get('/courses/{course}/curriculum', [TeacherDashboardController::class, 'curriculum'])->name('courses.curriculum');
    
    // Update Course Settings (Title, Price, Thumbnail, Status)
    Route::put('/courses/{course}', [TeacherDashboardController::class, 'updateCourse'])->name('courses.update');
    
    // Add this line: Delete Course Route
    Route::delete('/courses/{course}', [TeacherDashboardController::class, 'destroy'])->name('courses.destroy');

    // Chapter Management
    Route::post('/courses/{course}/chapters', [TeacherDashboardController::class, 'storeChapter'])->name('chapters.store');
    Route::delete('/chapters/{chapter}', [TeacherDashboardController::class, 'destroyChapter'])->name('chapters.destroy');

    // Lesson Management
    Route::post('/courses/{course}/lessons', [TeacherDashboardController::class, 'storeLesson'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [TeacherDashboardController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [TeacherDashboardController::class, 'destroyLesson'])->name('lessons.destroy');

    
    // Student & Wallet Management
    Route::get('/students', [TeacherDashboardController::class, 'students'])->name('students');
    Route::post('/send-money', [TeacherDashboardController::class, 'sendMoney'])->name('wallet.send');
    
    // --- Coupon Management (UPDATED) ---
    Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
    Route::delete('/coupons/bulk', [CouponController::class, 'bulkDestroy'])->name('coupons.bulk_destroy');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->name('coupons.destroy');

    
    // Profile
    Route::get('/profile', [TeacherDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [TeacherDashboardController::class, 'updateProfile'])->name('profile.update');
});

// Public or Authenticated routes (depending on your preference)
Route::get('/teachers', [App\Http\Controllers\Student\StudentDashboardController::class, 'teachers'])->name('student.teachers.index');
Route::get('/teachers/{id}', [App\Http\Controllers\Student\StudentDashboardController::class, 'showTeacher'])->name('student.teachers.show');

// Ensure the follow route exists (from previous setup)
Route::post('/teacher/{id}/follow', [App\Http\Controllers\Teacher\TeacherDashboardController::class, 'toggleFollow'])->middleware('auth')->name('teacher.follow');
Route::get('/teachers/{id}/journey', [App\Http\Controllers\Student\StudentDashboardController::class, 'teacherJourney'])->name('student.teachers.journey');

// --- STUDENT EXPERIENCE ROUTES ---
Route::middleware(['auth', 'verified'])->prefix('student')->name('student.')->group(function () {
    
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    
     // NEW SPARKS LAB ROUTE
    Route::get('/sparks-lab', [StudentDashboardController::class, 'sparks'])->name('sparks');
    Route::view('/phet-labs', 'student.phet')->name('phet');
    
    
    // NEW: Student Update Stage Route
    Route::put('/stage', [StudentDashboardController::class, 'updateStage'])->name('stage.update');
    
    Route::get('/wallet', [StudentDashboardController::class, 'wallet'])->name('wallet');
    Route::post('/wallet/charge', [StudentDashboardController::class, 'chargeWallet'])->name('wallet.charge');
    
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
    Route::post('/lesson/{lesson}/complete', [LessonCompletionController::class, 'complete'])->name('lesson.complete');

    Route::get('/browse', [StudentDashboardController::class, 'browse'])->name('browse');
    Route::post('/courses/{course}/enroll', [StudentDashboardController::class, 'enroll'])->name('enroll');

    Route::get('/learn/{course}', [ClassroomController::class, 'show'])->name('learn');
    Route::get('/learn/{course}/lesson/{lesson}', [ClassroomController::class, 'lesson'])->name('lesson.show');
    Route::get('/course/{course}/map', [CoursePathController::class, 'showMap'])->name('course.map');

    // Exams & Battles
    Route::get('/exams/{exam}/take', [App\Http\Controllers\Student\ExamTakerController::class, 'show'])->name('exam.take');
    Route::post('/exams/{exam}/submit', [App\Http\Controllers\Student\ExamTakerController::class, 'submit'])->name('exam.submit');
    Route::get('/exams/{exam}/results', [App\Http\Controllers\Student\ExamTakerController::class, 'results'])->name('exam.results');

     // Battles
    Route::get('/battle/lobby', [BattleController::class, 'lobby'])->name('battle.lobby');
    Route::post('/battle/matchmake', [BattleController::class, 'matchmake'])->name('battle.matchmake');
    Route::post('/battle/cancel', [BattleController::class, 'cancel'])->name('battle.cancel'); // Added this route
    Route::get('/battle/{battle}', [BattleController::class, 'arena'])->name('battle.arena');
    Route::get('/battle/{battle}/state', [BattleController::class, 'getState'])->name('battle.state');
    Route::post('/battle/{battle}/move', [BattleController::class, 'submitMove'])->name('battle.move');
});

// === FIX: Add Standard Profile Routes ===
// These are required by layouts/navigation.blade.php
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Override the 'login' named route to redirect guests to the Home page
// This ensures middleware redirection goes to Home (where the modal is) instead of /login
Route::get('/login', function () {
    return redirect()->route('home');
})->name('login');