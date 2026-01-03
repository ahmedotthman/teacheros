<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CouponController extends Controller
{
    /**
     * Display a listing of the coupons with filtering.
     */
    public function index(Request $request)
    {
        $teacherId = Auth::id();

        // 1. Fetch active courses for the dropdown (Generator & Filter)
        $courses = DB::table('courses')
            ->where('teacher_id', $teacherId)
            ->where('status', 'published')
            ->select('id', 'title')
            ->get();

        // 2. Base Query
        $query = DB::table('coupons')
            ->leftJoin('courses', 'coupons.course_id', '=', 'courses.id')
            ->select('coupons.*', 'courses.title as course_title');

        // 3. Security Scope: Teacher's courses OR Global coupons
        $query->where(function($q) use ($teacherId) {
            $q->where('courses.teacher_id', $teacherId)
              ->orWhereNull('coupons.course_id');
        });

        // 4. Apply Filter if a specific course is selected
        if ($request->filled('course_filter')) {
            $query->where('coupons.course_id', $request->course_filter);
        }

        // 5. Execute Query with Pagination
        $coupons = $query->orderBy('coupons.created_at', 'desc')
            ->paginate(50)
            ->withQueryString();

        return view('teacher.coupons.index', compact('coupons', 'courses'));
    }

    /**
     * Store newly created coupons (Bulk).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'quantity' => 'required|integer|min:1|max:100', 
            'expires_at' => 'nullable|date|after:today',
        ]);

        // Verify course belongs to authenticated teacher
        $course = DB::table('courses')
            ->where('id', $validated['course_id'])
            ->where('teacher_id', Auth::id())
            ->first();

        if (!$course) {
            abort(403, 'Unauthorized action.');
        }
        
        // Generate Prefix
        $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $course->title), 0, 3));
        if (empty($prefix)) $prefix = 'CRS';

        $dataToInsert = [];
        $now = now();

        for ($i = 0; $i < $validated['quantity']; $i++) {
            $code = $prefix . '-' . strtoupper(Str::random(6));
            
            $dataToInsert[] = [
                'course_id' => $validated['course_id'],
                'code' => $code,
                'discount_percentage' => 100,
                'usage_limit' => 1,
                'usage_count' => 0,
                'status' => 'active',
                'expires_at' => $validated['expires_at'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('coupons')->insert($dataToInsert);

        return back()->with('success', "تم إنشاء {$validated['quantity']} كوبون للكورس: {$course->title} بنجاح.");
    }

    /**
     * Remove the specified coupon.
     */
    public function destroy($id)
    {
        // Security Check: Only delete if linked to a course owned by the teacher
        $coupon = DB::table('coupons')
            ->join('courses', 'coupons.course_id', '=', 'courses.id')
            ->where('coupons.id', $id)
            ->where('courses.teacher_id', Auth::id())
            ->select('coupons.id')
            ->first();

        if ($coupon) {
            DB::table('coupons')->where('id', $id)->delete();
            return back()->with('success', 'تم حذف الكوبون.');
        }

        return back()->with('error', 'غير مصرح لك بحذف هذا الكوبون.');
    }

    /**
     * Bulk Remove coupons.
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|json',
        ]);

        $ids = json_decode($request->ids, true);

        if (is_array($ids) && count($ids) > 0) {
            // Security Check for Bulk Delete
            $validIds = DB::table('coupons')
                ->join('courses', 'coupons.course_id', '=', 'courses.id')
                ->whereIn('coupons.id', $ids)
                ->where('courses.teacher_id', Auth::id())
                ->pluck('coupons.id')
                ->toArray();

            if (count($validIds) > 0) {
                DB::table('coupons')->whereIn('id', $validIds)->delete();
                return back()->with('success', "تم حذف " . count($validIds) . " كوبون بنجاح.");
            }
        }

        return back()->with('error', 'لم يتم تحديد عناصر صالحة للحذف.');
    }
}