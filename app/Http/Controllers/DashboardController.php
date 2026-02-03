<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\DashboardBanner; // NEW: استيراد موديل DashboardBanner

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $yearCourses = collect(); // تهيئة كـ Collection فارغ
        $dashboardBanner = null; // تهيئة متغير البانر

        // منطق جلب الكورسات (كما هو)
        if ($user && $user->study_year_id == 15) {
            $yearCourses = Course::all();
        } else if ($user) {
            $yearCourses = Course::where('faculty_id', $user->faculty_id)
                                 ->where('study_year_id', $user->study_year_id)
                                 ->get();
        }

        // ----------------------------------------------------------------
        // NEW: منطق جلب البانر الديناميكي
        if ($user) {
            // 1. محاولة جلب بانر خاص بالكلية والسنة الدراسية للمستخدم
            $dashboardBanner = DashboardBanner::where('faculty_id', $user->faculty_id)
                                            ->where('study_year_id', $user->study_year_id)
                                            ->first();

            // 2. إذا لم يتم العثور عليه، محاولة جلب بانر خاص بالسنة الدراسية فقط
            if (!$dashboardBanner && $user->study_year_id) {
                $dashboardBanner = DashboardBanner::whereNull('faculty_id')
                                                ->where('study_year_id', $user->study_year_id)
                                                ->first();
            }

            // 3. إذا لم يتم العثور عليه، محاولة جلب بانر خاص بالكلية فقط
            if (!$dashboardBanner && $user->faculty_id) {
                $dashboardBanner = DashboardBanner::where('faculty_id', $user->faculty_id)
                                                ->whereNull('study_year_id')
                                                ->first();
            }

            // 4. إذا لم يتم العثور عليه، جلب البانر الافتراضي العام
            if (!$dashboardBanner) {
                $dashboardBanner = DashboardBanner::where('is_default', true)
                                                ->whereNull('faculty_id')
                                                ->whereNull('study_year_id')
                                                ->first();
            }
        }
        // ----------------------------------------------------------------

        $subscribedCourses = $user->courses ?? collect();

        return view('dashboard', compact('subscribedCourses', 'yearCourses', 'dashboardBanner'));
    }
}
