<?php

namespace App\Http\Controllers;

use App\Models\Code;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class UserCourseController extends Controller
{
    public function applyCourseCode(Request $request)
    {
        $user = auth()->user();
        $code = Code::where('code', $request->code)->first();

        if ($code && $code->course_id) {
            $user->courses()->attach($code->course_id);
            $code->delete(); // Delete the code from the table after it has been used
            return redirect()->back()->with('success', 'تم تطبيق الكود بنجاح');
        } else {
            return redirect()->back()->with('error', 'الكود غير صحيح، لم يتم تطبيق الكود');
        }
    }


    public function enroll(Request $request, Course $course)
    {
        $user = auth()->user();
        if (!$user->courses->contains($course->id)) {
            $user->courses()->attach($course->id);
            return redirect()->back()->with('success', 'تم التسجيل في الدورة بنجاح');
        }
        return redirect()->back()->with('info', 'أنت مسجل بالفعل في هذه الدورة');
    }

    public function unenroll(Request $request, Course $course)
    {
        $user = auth()->user();
        if ($user->courses->contains($course->id)) {
            $user->courses()->detach($course->id);
            return redirect()->back()->with('success', 'تم إلغاء التسجيل من الدورة بنجاح');
        }
        return redirect()->back()->with('info', 'أنت غير مسجل في هذه الدورة');
    }

    public function userCourses()
    {
        $user = auth()->user();
        $courses = $user->courses;
        return view('user.courses', compact('courses'));
    }

    public function courseUsers(Course $course)
    {
        $users = $course->users;
        return view('course.users', compact('course', 'users'));
    }
}
