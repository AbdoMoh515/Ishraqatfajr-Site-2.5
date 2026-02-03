<?php

namespace App\Http\Controllers;

use App\Models\ForeignLink;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ForeignLinkController extends Controller
{
    /**
     * Display a listing of the foreign links management page.
     */
    public function index()
    {
        $user = Auth::user();
        $studyYearId = $user->study_year_id;
        $courses = Course::where('study_year_id', $studyYearId)->get();

        return view('foreign_links_management', compact('courses'));
    }

    /**
     * Display the specified foreign link.
     */
    public function show(ForeignLink $foreignLink)
    {
        // Eager load necessary relations for the course structure
        $course = $foreignLink->module->lesson->course->load(['lessons.modules.videos', 'lessons.modules.audios', 'lessons.modules.exams', 'lessons.modules.files', 'lessons.modules.foreignLinks']);
        
        // The item variable will be the foreignLink itself
        $item = $foreignLink;

        return view('foreign_link', compact('item', 'course'));
    }

    /**
     * Store a newly created foreign link in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'module_id' => 'required|exists:modules,id',
                'title' => 'required|string|max:255',
                'url' => 'required|url|max:2048',
                'description' => 'nullable|string|max:1000',
            ]);

            ForeignLink::create($validatedData);
            return response()->json(['success' => true, 'message' => 'تم إضافة الرابط الخارجي بنجاح!']);

        } catch (ValidationException $e) {
            Log::error('Foreign link validation failed: ' . $e->getMessage(), ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Foreign link creation failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في إضافة الرابط الخارجي. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }

    /**
     * Show the form for editing the specified foreign link.
     */
    public function edit($id)
    {
        $foreignLink = ForeignLink::findOrFail($id);
        $user = Auth::user();
        $studyYearId = $user->study_year_id;
        $courses = Course::where('study_year_id', $studyYearId)->get();

        $currentModule = $foreignLink->module;
        $currentLesson = $currentModule->lesson;
        $lessonsInSameCourse = Lesson::where('course_id', $currentLesson->course_id)->get();
        $modulesInSameLesson = Module::where('lesson_id', $currentLesson->id)->get();


        return view('foreign_link_edit', compact('foreignLink', 'courses', 'currentLesson', 'lessonsInSameCourse', 'currentModule', 'modulesInSameLesson'));
    }

    /**
     * Update the specified foreign link in storage.
     */
    public function update(Request $request, $id)
    {
        $foreignLink = ForeignLink::findOrFail($id);

        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'url' => 'required|url|max:2048',
                'description' => 'nullable|string|max:1000',
                'module_id' => 'required|exists:modules,id',
            ]);

            $foreignLink->update($validatedData);
            return redirect()->route('dashboard.foreign-links.index')->with('success', 'تم تحديث الرابط الخارجي بنجاح!');
        } catch (ValidationException $e) {
            Log::error('Foreign link update validation failed: ' . $e->getMessage(), ['errors' => $e->errors()]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Foreign link update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في تحديث الرابط الخارجي. الرجاء المحاولة مرة أخرى: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified foreign link from storage.
     */
    public function destroy($id)
    {
        try {
            $foreignLink = ForeignLink::findOrFail($id);
            $foreignLink->delete();
            return response()->json(['success' => true, 'message' => 'تم حذف الرابط الخارجي بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Foreign link deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في حذف الرابط الخارجي. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }

    public function getForeignLinksByModule($moduleId)
    {
        return response()->json(
            ForeignLink::where('module_id', $moduleId)->select('id', 'title')->get()
        );
    }

    /**
     * AJAX: Get lessons by course ID for the dropdowns.
     */
    public function getLessonsByCourse($courseId)
    {
        $lessons = Lesson::where('course_id', $courseId)->orderBy('name')->get();
        return response()->json($lessons);
    }

    /**
     * AJAX: Get modules by lesson ID for the dropdowns.
     */
    public function getModulesByLesson($lessonId)
    {
        $modules = Module::where('lesson_id', $lessonId)->orderBy('name')->get();
        return response()->json($modules);
    }
}


