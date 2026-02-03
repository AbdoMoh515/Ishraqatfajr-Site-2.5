<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;
use App\Models\StudyYear;
use App\Models\TestBankCourse;
use App\Models\TestBankSubject;
use App\Models\TestBankQuestion;
use Illuminate\Support\Facades\Auth;

class StudentTestBankController extends Controller
{
    /**
     * Show the Setup Page.
     * UPDATED: Now passes faculties directly to the view (Like Admin Page).
     */
    public function index()
    {
        $faculties = Faculty::all();
        return view('student.test_bank.setup', compact('faculties'));
    }

    /**
     * The "Engine": Generates the quiz based on user settings.
     */
    public function generateQuiz(Request $request)
    {
        $validated = $request->validate([
            'subject_ids' => 'required|array|min:1',
            'subject_ids.*' => 'exists:test_bank_subjects,id',
            'question_count' => 'required|integer|min:1',
            'mode' => 'required|in:practice,exam',
        ]);

        $subjectIds = $validated['subject_ids'];
        $totalQuestions = $validated['question_count'];
        $mode = $validated['mode'];
        $subjectCount = count($subjectIds);

        // 1. Calculate questions per subject
        $baseCount = floor($totalQuestions / $subjectCount);
        $remainder = $totalQuestions % $subjectCount;

        $finalQuestions = collect();

        foreach ($subjectIds as $index => $subjectId) {
            // Distribute remainder
            $countForThisSubject = $baseCount + ($index < $remainder ? 1 : 0);

            if ($countForThisSubject > 0) {
                // 2. Fetch Random Questions
                $questions = TestBankQuestion::with('testBankChoices')
                    ->where('test_bank_subject_id', $subjectId)
                    ->inRandomOrder()
                    ->limit($countForThisSubject)
                    ->get();
                
                $finalQuestions = $finalQuestions->merge($questions);
            }
        }
        
        return view('student.test_bank.quiz', [
            'questions' => $finalQuestions,
            'mode' => $mode,
            'timer_seconds' => $totalQuestions * 60
        ]);
    }

    // --- AJAX Helpers ---
    // Note: getFaculties is no longer needed for AJAX, but we keep the others.

    public function getStudyYears($facultyId) {
        return response()->json(StudyYear::where('faculty_id', $facultyId)->get());
    }

    public function getCourses($studyYearId) {
        return response()->json(TestBankCourse::where('study_year_id', $studyYearId)->get());
    }

    public function getSubjects($courseId) {
        return response()->json(TestBankSubject::where('test_bank_course_id', $courseId)->get());
    }
}