<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherManagementController extends Controller
{
    public function index()
    {
        $teachers = User::where('role', 'teacher')->latest()->paginate(20);
        return view('admin.teachers.index', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'phone' => 'nullable|string',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'teacher',
            'phone' => $validated['phone'],
            'is_active' => true,
        ]);

        return back()->with('success', 'تم إضافة المعلم بنجاح.');
    }

    public function update(Request $request, User $teacher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$teacher->id,
            'password' => 'nullable|min:8',
        ]);

        $teacher->name = $validated['name'];
        $teacher->email = $validated['email'];
        if ($request->filled('password')) {
            $teacher->password = Hash::make($validated['password']);
        }
        $teacher->save();

        return back()->with('success', 'تم تحديث بيانات المعلم.');
    }

    public function destroy(User $teacher)
    {
        // Add logic to check if teacher has courses/students to prevent orphan data
        // For now, we just delete
        $teacher->delete();
        return back()->with('success', 'تم حذف حساب المعلم.');
    }
}