<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Course;
use App\Models\Lesson; // Added Lesson model for fetching lessons by course
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // For error logging

class ModuleController extends Controller
{

    public function index()
    {
        // Get the currently logged-in user's study year ID
        $user = Auth::user();
        $studyYearId = $user->study_year_id;
    
        // Get courses in that study year
        $courses = \App\Models\Course::where('study_year_id', $studyYearId)->get(); // Get full course objects
        
        // Pass courses to the view for the main dropdown
        return view('modules.index', compact('courses'));
    }
    

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'lesson_id' => 'required|exists:lessons,id',
        ]);

        try {
            Module::create($validatedData);
            return back()->with('success', 'تم إنشاء المادة بنجاح.');
        } catch (\Exception $e) {
            Log::error('Module store failed: ' . $e->getMessage());
            return back()->with('error', 'فشل في إضافة المادة. الرجاء المحاولة مرة أخرى.');
        }
    }

    public function edit($id)
    {
        $module = Module::findOrFail($id);
        $user = Auth::user();
        $studyYearId = $user->study_year_id;
        $courses = Course::where('study_year_id', $studyYearId)->get();

        // Get the lesson associated with the module
        $currentLesson = $module->lesson;
        // Get all lessons belonging to the same course as the current module's lesson
        $lessonsInSameCourse = Lesson::where('course_id', $currentLesson->course_id)->get();


        return view('modules.edit', compact('module', 'courses', 'currentLesson', 'lessonsInSameCourse'));
    }

    public function update(Request $request, $id)
    {
        $module = Module::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'lesson_id' => 'required|exists:lessons,id', // Ensure lesson_id is required for update
        ]);

        try {
            $module->update($validatedData);
            return redirect()->route('modules.index')->with('success', 'تم تحديث المادة بنجاح.');
        } catch (\Exception $e) {
            Log::error('Module update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في تحديث المادة. الرجاء المحاولة مرة أخرى.');
        }
    }

    public function destroy($id)
    {
        try {
            $module = Module::findOrFail($id);
            $module->delete();

            // Return JSON response for AJAX deletion
            return response()->json(['success' => true, 'message' => 'تم حذف المادة بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Module deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في حذف المادة. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }

    /**
     * AJAX: Get modules by lesson ID.
     * @param int $lessonId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getModulesByLesson($lessonId)
    {
        return response()->json(
            Module::where('lesson_id', $lessonId)->get()
        );
    }
}
