<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supporter; // تأكد من استيراد موديل Supporter
use App\Models\Course;    // تأكد من استيراد موديل Course (إذا لم يكن موجوداً، ستحتاج لإنشائه)

class HomeController extends Controller
{
    public function index()
    {
        // جلب أقدم 3 داعمين
        // تأكد أن موديل Supporter موجود وأن لديه عمود created_at أو استخدم orderBy('id', 'asc')
                $supporters = Supporter::orderBy('order', 'asc')->take(3)->get();

        // جلب أحدث 3 كورسات
        // تأكد أن موديل Course موجود وأن لديه عمود created_at أو استخدم latest()
        $latestCourses = Course::latest()->take(3)->get();

        return view('welcome', compact('supporters', 'latestCourses'));
    }
}
