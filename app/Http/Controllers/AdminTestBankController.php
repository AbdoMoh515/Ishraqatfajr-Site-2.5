<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;
use App\Models\StudyYear;
use App\Models\TestBankCourse;
use App\Models\TestBankSubject;
use App\Models\TestBankQuestion;
use App\Models\TestBankChoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AdminTestBankController extends Controller
{
    /**
     * Display the main test bank management page.
     */
    public function index()
    {
        // Admins/Owners see all faculties
        $faculties = Faculty::all();
        
        return view('admin.test_bank.index', compact('faculties'));
    }

    // --- AJAX Functions for Cascading Dropdowns ---

    /**
     * AJAX: Get study years by faculty ID.
     */
    public function getStudyYearsByFaculty($facultyId)
    {
        $studyYears = StudyYear::where('faculty_id', $facultyId)->get();
        return response()->json($studyYears);
    }

    /**
     * AJAX: Get test bank courses by study year ID.
     */
    public function getCoursesByStudyYear($studyYearId)
    {
        $courses = TestBankCourse::where('study_year_id', $studyYearId)->get();
        return response()->json($courses);
    }

    /**
     * AJAX: Get test bank subjects by course ID.
     */
    public function getSubjectsByCourse($courseId)
    {
        $subjects = TestBankSubject::where('test_bank_course_id', $courseId)->get();
        return response()->json($subjects);
    }


    // --- THIS IS THE MISSING FUNCTION ---
    /**
     * Process a single chunk of questions for the Test Bank.
     * Uses robust parser and your custom question numbering.
     */
    public function storeAutomaticChunk(Request $request)
    {
        $validated = $request->validate([
            'test_bank_subject_id' => 'required|exists:test_bank_subjects,id',
            'questions_text'       => 'required|string',
        ]);

        $subjectId = $validated['test_bank_subject_id'];

        try {
            DB::beginTransaction();

            // --- Your Custom Numbering Logic ---
            // 1. Find the current highest question number for this subject
            $maxNumber = TestBankQuestion::where('test_bank_subject_id', $subjectId)->max('question_number');
            $currentNumber = $maxNumber ? $maxNumber + 1 : 1; // Start from 1 if no questions exist
            // --- End of Numbering Logic ---

            // --- ROBUST PARSING LOGIC (Adapted for Test Bank) ---
            $rawText = str_replace("\r", "", (string)$validated['questions_text']);
            $questionBlocks = preg_split('/\n\s*\n+/', trim($rawText), -1, PREG_SPLIT_NO_EMPTY);

            $totalImported = 0;
            $failedBlocks = [];
            $importErrors = [];

            foreach ($questionBlocks as $blockIndex => $block) {
                $blockOriginal = $block;
                $block = trim($block);
                if ($block === '') continue;

                $answerLetter = null;
                if (preg_match('/^\s*Answer\s*:\s*([a-f])/im', $block, $answerMatches)) {
                    $answerLetter = strtolower($answerMatches[1]);
                    $block = preg_replace('/^\s*Answer\s*:\s*.+$/im', '', $block);
                } else {
                    $failedBlocks[] = $blockOriginal;
                    $importErrors[] = "Block #" . ($blockIndex + 1) . ": Could not find 'Answer:' line.";
                    continue;
                }

                $parts = preg_split('/^\s*([a-f])\)\s*/im', trim($block), -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
                if (count($parts) < 3) {
                    $failedBlocks[] = $blockOriginal;
                    $importErrors[] = "Block #" . ($blockIndex + 1) . ": Not enough parts.";
                    continue;
                }

                // We ignore the number (e.g., "1.") in the text, as requested
                $questionText = trim(preg_replace('/^\s*\d+\.\s*/', '', $parts[0]));
                if ($questionText === '') {
                   $failedBlocks[] = $blockOriginal;
                   $importErrors[] = "Block #" . ($blockIndex + 1) . ": Question text is empty.";
                   continue;
                }

                $options = [];
                $foundAnswerInOptions = false;
                for ($i = 1; $i < count($parts); $i += 2) {
                    if (!isset($parts[$i+1])) {
                        $failedBlocks[] = $blockOriginal;
                        $importErrors[] = "Block #" . ($blockIndex + 1) . ": Option '{$parts[$i]})' has no text.";
                        continue 2; 
                    }
                    $label = strtolower(trim($parts[$i]));
                    $text = trim($parts[$i+1]);
                    $isCorrect = ($label === $answerLetter);
                    $options[] = ['label' => $label, 'text' => $text, 'is_correct' => $isCorrect];
                    if ($isCorrect) $foundAnswerInOptions = true;
                }

                if (count($options) < 2 || !$foundAnswerInOptions) {
                   $failedBlocks[] = $blockOriginal;
                   $importErrors[] = "Block #" . ($blockIndex + 1) . ": Options error (min 2, or answer not found).";
                   continue;
                }
                // --- End of Parser ---

                // Create question in DB
                $question = TestBankQuestion::create([
                    'test_bank_subject_id' => $subjectId,
                    'question'             => $questionText,
                    'question_number'      => $currentNumber // Assign your custom number
                ]);

                // Create choices in DB
                foreach ($options as $opt) {
                    TestBankChoice::create([
                        'test_bank_question_id' => $question->id,
                        'choice_text' => $opt['text'],
                        'is_correct'  => $opt['is_correct'],
                    ]);
                }
                
                $totalImported++;
                $currentNumber++; // Increment for the next question
            }
            
            DB::commit();

            return response()->json([
                'success'       => true,
                'imported'      => $totalImported,
                'failed_count'  => count($failedBlocks),
                'failed_blocks' => $failedBlocks,
                'import_errors' => $importErrors
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Test Bank chunk store failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
    // --- END OF MISSING FUNCTION ---


    /**
     * Store a new TestBankCourse.
     */
    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'study_year_id' => 'required|exists:study_years,id'
        ]);

        try {
            $course = TestBankCourse::create($validated);
            
            // Return the new course so JS can add it to the dropdown
            return response()->json([
                'success' => true, 
                'message' => 'تم إنشاء الكورس بنجاح!',
                'course'  => $course 
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to store test bank course: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ في الخادم.'], 500);
        }
    }

    /**
     * Store a new TestBankSubject.
     */
    public function storeSubject(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'test_bank_course_id' => 'required|exists:test_bank_courses,id'
        ]);

        try {
            $subject = TestBankSubject::create($validated);

            // Return the new subject so JS can add it to the dropdown
            return response()->json([
                'success' => true, 
                'message' => 'تم إنشاء المادة بنجاح!',
                'subject' => $subject
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to store test bank subject: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ في الخادم.'], 500);
        }
    }
    public function editCourse(TestBankCourse $course)
    {
        return view('admin.test_bank.edit_course', compact('course'));
    }

    /**
     * Update the specified TestBankCourse.
     */
    public function updateCourse(Request $request, TestBankCourse $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $course->update($validated);

        return redirect()->route('admin.test_bank.index')->with('success', 'تم تحديث اسم الكورس بنجاح!');
    }

    /**
     * Delete the specified TestBankCourse.
     */
    public function destroyCourse(TestBankCourse $course)
    {
        try {
            // The database cascade will delete all subjects and questions
            $course->delete();
            return response()->json(['success' => true, 'message' => 'تم حذف الكورس وكل ما يتبعه بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Failed to delete test bank course: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ. لا يمكن حذف الكورس.'], 500);
        }
    }

    /**
     * Show the form for editing a TestBankSubject.
     */
    public function editSubject(TestBankSubject $subject)
    {
        return view('admin.test_bank.edit_subject', compact('subject'));
    }

    /**
     * Update the specified TestBankSubject.
     */
    public function updateSubject(Request $request, TestBankSubject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $subject->update($validated);

        return redirect()->route('admin.test_bank.index')->with('success', 'تم تحديث اسم المادة بنجاح!');
    }

    /**
     * Delete the specified TestBankSubject.
     */
    public function destroySubject(TestBankSubject $subject)
    {
        try {
            // The database cascade will delete all questions
            $subject->delete();
            return response()->json(['success' => true, 'message' => 'تم حذف المادة وكل أسئلتها بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Failed to delete test bank subject: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ. لا يمكن حذف المادة.'], 500);
        }
    }

      public function editQuestion(Request $request)
    {
        $validated = $request->validate([
            'subject_id'      => 'required|exists:test_bank_subjects,id',
            'question_number' => 'required|integer|min:1',
        ]);

        $question = TestBankQuestion::with('testBankChoices')
            ->where('test_bank_subject_id', $validated['subject_id'])
            ->where('question_number', $validated['question_number'])
            ->firstOrFail(); // Will show 404 if not found

        return view('admin.test_bank.edit_question', compact('question'));
    }

    /**
     * Update the specified TestBankQuestion.
     */
    public function updateQuestion(Request $request, TestBankQuestion $question)
    {
        $validated = $request->validate([
            'question_text'  => 'required|string',
            'choices'        => 'required|array',
            'choices.*.text' => 'required|string',
            'correct_choice' => 'required|exists:test_bank_choices,id',
        ]);

        try {
            DB::beginTransaction();
            
            // 1. Update the question text
            $question->update(['question' => $validated['question_text']]);

            // 2. Update the choices
            foreach ($validated['choices'] as $choiceId => $data) {
                $choice = TestBankChoice::findOrFail($choiceId);
                
                // Security check: Make sure the choice belongs to this question
                if ($choice->test_bank_question_id == $question->id) {
                    $choice->update([
                        'choice_text' => $data['text'],
                        'is_correct'  => ($choiceId == $validated['correct_choice'])
                    ]);
                }
            }
            
            DB::commit();

            return redirect()->route('admin.test_bank.index')->with('success', 'تم تحديث السؤال بنجاح!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Test Bank question update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل تحديث السؤال. حدث خطأ.');
        }
    }

    /**
     * Delete a question using its subject_id and question_number.
     */
    public function destroyQuestion(Request $request)
    {
        $validated = $request->validate([
            'subject_id'      => 'required|exists:test_bank_subjects,id',
            'question_number' => 'required|integer|min:1',
        ]);

        try {
            $question = TestBankQuestion::where('test_bank_subject_id', $validated['subject_id'])
                ->where('question_number', $validated['question_number'])
                ->first();

            if (!$question) {
                return response()->json(['success' => false, 'message' => 'لم يتم العثور على السؤال بهذا الرقم.'], 404);
            }

            // The database cascade will delete its choices
            $question->delete();

            // Note: We are NOT re-ordering question numbers. Deleting #55 leaves a gap.
            // This is the safest way.

            return response()->json(['success' => true, 'message' => 'تم حذف السؤال (رقم ' . $validated['question_number'] . ') بنجاح.']);

        } catch (\Exception $e) {
            Log::error('Failed to delete test bank question: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ. لا يمكن حذف السؤال.'], 500);
        }
    }

}