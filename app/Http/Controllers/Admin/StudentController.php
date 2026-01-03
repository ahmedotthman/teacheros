<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * List all students with filters.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'student');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%")
                  ->orWhere('id', $term);
            });
        }

        if ($request->filled('status')) {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }

        $students = $query->latest()->paginate(20);

        return view('admin.students.index', compact('students'));
    }

    /**
     * Show the "Everything" dashboard for a specific student.
     */
    public function show(User $student)
    {
        if ($student->role !== 'student') {
            abort(404);
        }

        // Load all necessary relationships for the detailed view
        $student->load([
            'enrolledCourses',
            'examAttempts.exam', // Assuming ExamAttempt belongsTo Exam
            'transactions' => function($q) { $q->latest(); },
            // 'activityLogs' => function($q) { $q->latest()->take(20); } // Uncomment if you have this relationship
        ]);

        // Calculate some aggregate stats
        $stats = [
            'total_spent' => $student->transactions()->where('status', 'paid')->sum('amount'),
            'courses_completed' => $student->enrolledCourses->where('pivot.progress', 100)->count(),
            'exams_passed' => $student->examAttempts->where('status', 'passed')->count(),
            'avg_score' => $student->examAttempts->avg('score') ?? 0,
        ];

        return view('admin.students.show', compact('student', 'stats'));
    }

    /**
     * Store a new student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
            'is_active' => true,
        ]);

        return back()->with('success', 'Student account created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(User $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update student profile details.
     */
    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($student->id)],
            'phone' => 'nullable|string',
            'password' => 'nullable|min:8',
            'is_active' => 'boolean',
            'wallet_balance' => 'nullable|numeric', // Allow direct wallet edit here too
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'is_active' => $request->has('is_active'),
        ];

        if ($request->filled('wallet_balance')) {
            $data['wallet_balance'] = $validated['wallet_balance'];
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $student->update($data);

        return redirect()->route('admin.students.show', $student)
                         ->with('success', 'Student profile updated successfully.');
    }

    /**
     * Toggle Ban Status.
     */
    public function toggleBan(User $student)
    {
        if ($student->role === 'admin') {
            return back()->with('error', 'Cannot ban an admin.');
        }

        $student->update(['is_active' => !$student->is_active]);

        $message = $student->is_active ? 'Student activated.' : 'Student banned.';
        return back()->with('success', $message);
    }

    /**
     * Delete student.
     */
    public function destroy(User $student)
    {
        if ($student->role === 'admin') abort(403);
        
        // Optional: Delete related data or use soft deletes
        $student->delete();

        return redirect()->route('admin.students.index')
                         ->with('success', 'Student account deleted permanently.');
    }
}