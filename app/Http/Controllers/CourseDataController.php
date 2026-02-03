<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\VisitedSection;
use Illuminate\Http\Request;

class CourseDataController extends Controller
{
    public function single($id, $model_name, $data)
    {
        // Load the course and its lessons -> modules -> content (videos, etc.)
        $course = Course::with([
            'lessons.modules.videos',
            'lessons.modules.audios',
            'lessons.modules.exams',
            'lessons.modules.files',
            'lessons.modules.foreignlinks',
        ])->find($id);

        if (!$course) {
            return response()->json(['error' => 'Course not found'], 404);
        }

        // Dynamically resolve the model (Video, Audio, etc.)
        $modelClass = "App\\Models\\" . ucfirst($model_name);

        if (!class_exists($modelClass)) {
            return response()->json(['error' => 'Invalid model'], 400);
        }

        $item = $modelClass::find($data);

        if (!$item) {
            return response()->json(['error' => ucfirst($model_name) . ' not found'], 404);
        }

        // Track the visited section
        VisitedSection::updateOrCreate([
            'user_id' => auth()->id(),
            'course_id' => $id,
            'model_name' => $model_name,
            'data_id' => $data,
        ]);

        // Return the appropriate view
        switch ($model_name) {
            case 'Video':
                return view('courses.video', compact('course', 'item'));
            case 'Audio':
                return view('courses.audio', compact('course', 'item'));
            case 'File':
            case 'WeekTrek':
                return view('courses.file', compact('course', 'item'));
            case 'Exam':
                return view('courses.exam', compact('course', 'item'));
            case 'ForeignLink':
                return view('courses.foreign_link', compact('course', 'item'));
            default:
                return abort(404, 'View for model not found');
        }
    }
}
