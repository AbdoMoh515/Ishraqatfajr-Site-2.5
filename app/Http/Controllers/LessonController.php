<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // For error logging

class LessonController extends Controller
{
    public function index()
    {
        $courses = Course::where('study_year_id', Auth::user()->study_year_id)->get();
        // The $lessons variable is used for the table display, which will be removed from the main section
        // but kept for the list if you still want it.
        // For the new edit/delete section, we will fetch lessons dynamically via AJAX.
        // So, for now, just pass courses.
        // If you still want the table, ensure $lessons is passed.
        $lessons = Lesson::whereIn('course_id', $courses->pluck('id'))->latest()->paginate(10);


        return view('lessons.index', compact('courses', 'lessons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
        ]);

        try {
            Lesson::create($request->only('name', 'course_id'));
            return back()->with('success', 'تم إنشاء العام الدراسي للمحتوى بنجاح.');
        } catch (\Exception $e) {
            Log::error('Lesson store failed: ' . $e->getMessage());
            return back()->with('error', 'فشل في إضافة العام الدراسي للمحتوى. الرجاء المحاولة مرة أخرى.');
        }
    }

    public function edit($id)
    {
        $lesson = Lesson::findOrFail($id);
        $courses = Course::where('study_year_id', Auth::user()->study_year_id)->get();

        return view('lessons.edit', compact('lesson', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
        ]);

        try {
            $lesson->update($request->only('name', 'course_id'));
            return redirect()->route('lesson.index')->with('success', 'تم تعديل العام الدراسي للمحتوى بنجاح.');
        } catch (\Exception $e) {
            Log::error('Lesson update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في تعديل العام الدراسي للمحتوى. الرجاء المحاولة مرة أخرى.');
        }
    }

    public function destroy($id)
    {
        try {
            $lesson = Lesson::findOrFail($id);
            $lesson->delete();

            // Return JSON response for AJAX deletion
            return response()->json(['success' => true, 'message' => 'تم حذف العام الدراسي للمحتوى بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Lesson deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في حذف العام الدراسي للمحتوى. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }

    /**
     * AJAX: Get lessons by course ID.
     * @param int $courseId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLessonsByCourse($courseId)
    {
        return response()->json(
            Lesson::where('course_id', $courseId)->get()
        );
    }
}
