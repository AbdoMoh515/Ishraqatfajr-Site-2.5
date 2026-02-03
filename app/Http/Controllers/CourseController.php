<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\StudyYear;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $faculties = \App\Models\Faculty::with(['studyYears.courses'])->get();
    
        return view('courses.index', compact('faculties'));
    }
    

    public function all()
    {
        $faculties = Faculty::all();
        $studyYears = StudyYear::all();
        return view('courses.all', compact( 'faculties', 'studyYears'));
    }

    public function create()
    {
        $faculties = Faculty::all();
        $studyYears = StudyYear::all();
        return view('courses.create', compact('faculties', 'studyYears'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'desc' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'study_year_id' => 'required|exists:study_years,id',
            'faculty_id' => 'required|exists:faculties,id',
        ]);

        if ($request->hasFile('photo')) {
            $file_name = time() . '.' . $request->photo->getClientOriginalExtension();
            $request->photo->move(public_path('courses'), $file_name);
        }

        Course::create([
            'name' => $validatedData['name'],
            'desc' => $validatedData['desc'],
            'photo' => $file_name,
            'study_year_id' => $validatedData['study_year_id'],
            'faculty_id' => $validatedData['faculty_id'],
        ]);

        return redirect()->back()->with('success', 'تم إنشاء الدورة بنجاح');
    }

    public function show($id)
    {
        $course = Course::find($id);
        if (!$course) {
            abort(404, "No course found.");
        }
        return view('courses.show', compact('course'));
    }

    public function single($id)
    {
        $course = Course::with([
            'lessons.modules.videos',
            'lessons.modules.audios',
            'lessons.modules.exams',
            'lessons.modules.files',
            'lessons.modules.foreignLinks',
        ])->find($id);

        return view('courses.single', compact('course'));
    }

    public function getCourseJson($id)
    {
    $course = Course::findOrFail($id);
    return response()->json($course);
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
    
        return response()->json(['success' => true, 'message' => 'Course deleted successfully.']);
    }
    

}
