<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // Ensure Log facade is imported

class ExamController extends Controller
{
    /**
     * Display the unified exam management page.
     */
    public function index()
    {
        $user = Auth::user();
        $studyYearId = $user->study_year_id;
        $courses = Course::where('study_year_id', $studyYearId)->get();

        // For the manual question form, we need modules
        $modulesForManual = Module::whereIn('lesson_id', Lesson::whereIn('course_id', $courses->pluck('id'))->pluck('id'))->get();
        $examsForManual = Exam::with('module')->get(); // For existing exams dropdown in manual section

        return view('exam_management', compact('courses', 'modulesForManual', 'examsForManual'));
    }

    /**
     * Store a newly created exam with questions manually.
     */
    public function storeManual(Request $request)
    {
        // This validation and logic remains correct.
        $validatedData = $request->validate([
            'exam_title' => 'required|string|max:255',
            'module_id' => 'required|exists:modules,id',
            'questions' => 'required|array',
            'questions.*.question_text' => 'required|string|max:255',
            'questions.*.choices' => 'required|array|min:2',
            'questions.*.choices.*.text' => 'required|string|max:255',
            'questions.*.choices.*.is_correct' => 'required|boolean',
        ]);

        try {
            DB::beginTransaction();

            $exam = Exam::create([
                'title' => $request->input('exam_title'),
                'module_id' => $request->input('module_id'),
            ]);

            foreach ($request->input('questions') as $questionData) {
                $question = Question::create([
                    'exam_id' => $exam->id,
                    'question' => $questionData['question_text'],
                ]);

                foreach ($questionData['choices'] as $choiceData) {
                    Choice::create([
                        'question_id' => $question->id,
                        'choice_text' => $choiceData['text'],
                        'is_correct' => $choiceData['is_correct'],
                    ]);
                }
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'تم إنشاء الاختبار يدوياً بنجاح!']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Manual exam store failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في إضافة الاختبار يدوياً. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }

public function storeAutomatic(Request $request)
    {
        $request->validate([
            'module_id'    => 'required|exists:modules,id',
            'exam_action'  => 'required',
            'questions_text' => 'required|string',
            'new_exam_name'  => 'required_if:exam_action,new'
        ]);

        try {
            DB::beginTransaction();

            $exam = null;
            if ($request->exam_action === 'new') {
                $exam = Exam::create([
                    'module_id' => $request->module_id,
                    'title'     => $request->new_exam_name
                ]);
            } else {
                $exam = Exam::findOrFail($request->exam_action);
            }

            // --- NEW ROBUST PARSING LOGIC START ---
            // This new logic correctly handles multi-line questions and options.

            $rawText = str_replace("\r", "", (string)$request->questions_text);
            // Split the text into individual question blocks
            $questionBlocks = preg_split('/\n\s*\n+/', trim($rawText), -1, PREG_SPLIT_NO_EMPTY);

            $totalImported = 0;
            $failedBlocks = [];
            $importErrors = [];

            foreach ($questionBlocks as $blockIndex => $block) {
                $blockOriginal = $block;
                $block = trim($block);
                if ($block === '') continue;

                // 1. Find and remove the answer line first
                $answerLetter = null;
                // This regex finds "Answer: X" and saves the letter "X"
                if (preg_match('/^\s*Answer\s*:\s*([a-f])/im', $block, $answerMatches)) {
                    $answerLetter = strtolower($answerMatches[1]);
                    // Remove the answer line from the block so it doesn't interfere
                    $block = preg_replace('/^\s*Answer\s*:\s*.+$/im', '', $block);
                } else {
                    // If no "Answer:" line is found, skip this block
                    $failedBlocks[] = $blockOriginal;
                    $importErrors[] = "Block #" . ($blockIndex + 1) . ": Could not find 'Answer:' line.";
                    continue;
                }

                // 2. Split the remaining block by option markers (e.g., "a)", "b)").
                // This regex splits by the option letter AND captures the letter.
                $parts = preg_split(
                    '/^\s*([a-f])\)\s*/im', // The delimiter (e.g., "a) ")
                    trim($block),           // The text (with answer line removed)
                    -1,                     // No limit
                    PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY
                );

                // We must have at least 3 parts: [Question], [a], [Option A text]
                if (count($parts) < 3) {
                    $failedBlocks[] = $blockOriginal;
                    $importErrors[] = "Block #" . ($blockIndex + 1) . ": Not enough parts. Needs at least a question and one option.";
                    continue;
                }

                // 3. The first part is ALWAYS the question text.
                // This will now include all lines of a multi-line question.
                $questionText = trim(preg_replace('/^\s*\d+\.\s*/', '', $parts[0]));

                if ($questionText === '') {
                   $failedBlocks[] = $blockOriginal;
                   $importErrors[] = "Block #" . ($blockIndex + 1) . ": Question text is empty.";
                   continue;
                }

                $options = [];
                $foundAnswerInOptions = false;

                // 4. Loop through the rest of the parts, two at a time
                // (e.g., 'a', 'Option A text', 'b', 'Option B text')
                // $i = 1 (skips question), $i += 2 (jumps from letter to letter)
                for ($i = 1; $i < count($parts); $i += 2) {

                    if (!isset($parts[$i+1])) {
                        // This means we have a letter without text, e.g., ... c) [end of block]
                        $failedBlocks[] = $blockOriginal;
                        $importErrors[] = "Block #" . ($blockIndex + 1) . ": Option '{$parts[$i]})' has no text.";
                        continue 2; // Skip to the next question block
                    }

                    $label = strtolower(trim($parts[$i])); // 'a'
                    $text = trim($parts[$i+1]);           // 'Option A text'

                    $isCorrect = ($label === $answerLetter);
                    $options[] = ['label' => $label, 'text' => $text, 'is_correct' => $isCorrect];

                    if ($isCorrect) {
                        $foundAnswerInOptions = true;
                    }
                }

                if (count($options) < 2) {
                   $failedBlocks[] = $blockOriginal;
                   $importErrors[] = "Block #" . ($blockIndex + 1) . ": Not enough options found (minimum 2).";
                   continue;
                }

                if (!$foundAnswerInOptions) {
                   $failedBlocks[] = $blockOriginal;
                   $importErrors[] = "Block #" . ($blockIndex + 1) . ": The answer '{$answerLetter})' does not match any of the options provided.";
                   continue;
                }

                // --- END OF NEW PARSING LOGIC ---

                // 5. Create question and choices in DB (this logic is unchanged and correct)
                $question = Question::create([
                    'exam_id'  => $exam->id,
                    'question' => $questionText
                ]);

                // We are using the 'is_correct' boolean, which you confirmed is correct.
                foreach ($options as $opt) {
                    Choice::create([
                        'question_id' => $question->id,
                        'choice_text' => $opt['text'],
                        'is_correct'  => $opt['is_correct'],
                    ]);
                }

                $totalImported++;
            }

            DB::commit();

            $message = "تم استيراد $totalImported سؤال بنجاح.";
            if ($failedBlocks) {
                $message .= " تم تخطي " . count($failedBlocks) . " كتلة بسبب الأخطاء.";
            }

            // We reload the exam with all its questions and choices to send back to the browser.
            $examWithDetails = Exam::with('questions.choices')->find($exam->id);

            return response()->json([
                'success'       => true,
                'message'       => $message,
                'exam'          => $examWithDetails, // This is the crucial part for the preview
                'import_errors' => $importErrors,  // Will now show more useful errors
                'failed_blocks' => $failedBlocks
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // --- SYNTAX ERROR FIX ---
            // Corrected the broken single quotes in the Log::error line.
            Log::error('Automatic exam store failed: Exception: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' in ' . $e->getFile());
            
            // --- TYPO FIX ---
            // Corrected (الأسBلة) to (الأسئلة)
            return response()->json(['success' => false, 'message' => 'فشل في إضافة الأسئلة تلقائياً. حدث خطأ بالخادم: ' . $e->getMessage()], 500);
        }
    }


    /**
     * Show the form for editing the specified exam.
     */
    public function edit($id)
    {
        $exam = Exam::with('questions.choices')->findOrFail($id);
        $user = Auth::user();
        $studyYearId = $user->study_year_id;
        $courses = Course::where('study_year_id', $studyYearId)->get();

        $currentModule = $exam->module;
        $currentLesson = $currentModule->lesson;
        $lessonsInSameCourse = Lesson::where('course_id', $currentLesson->course_id)->get();
        $modulesInSameLesson = Module::where('lesson_id', $currentLesson->id)->get();

        return view('exam_edit', compact('exam', 'courses', 'currentLesson', 'lessonsInSameCourse', 'currentModule', 'modulesInSameLesson'));
    }

    /**
     * Update the specified exam in storage.
     */
     public function update(Request $request, $id)
    {
        Log::info('Exam update request received for exam ID: ' . $id);
        Log::info('Request data: ', $request->all());

        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'module_id' => 'required|exists:modules,id',
                'questions' => 'sometimes|array', // 'sometimes' allows for exams with 0 questions
                'questions.*.id' => 'nullable|exists:questions,id',
                'questions.*.question_text' => 'required|string|max:255',
                'questions.*.choices' => 'required|array|min:1',
                'questions.*.choices.*.id' => 'nullable|exists:choices,id',
                'questions.*.choices.*.text' => 'required|string|max:255',
                'questions.*.correct_choice' => 'required',
            ]);

            DB::beginTransaction();

            $exam = Exam::findOrFail($id);
            $exam->update([
                'title' => $validatedData['title'],
                'module_id' => $validatedData['module_id'],
            ]);

            $incomingQuestionIds = [];
            if (isset($validatedData['questions'])) {
                foreach ($validatedData['questions'] as $qKey => $questionData) {
                    $question = Question::updateOrCreate(
                        ['id' => $questionData['id'] ?? null, 'exam_id' => $exam->id],
                        ['question' => $questionData['question_text']]
                    );
                    $incomingQuestionIds[] = $question->id;

                    $incomingChoiceIds = [];
                    $correctChoiceKey = $questionData['correct_choice'];

                    foreach ($questionData['choices'] as $cKey => $choiceData) {
                        $isCorrect = ($cKey == $correctChoiceKey);
                        $choice = Choice::updateOrCreate(
                            ['id' => $choiceData['id'] ?? null, 'question_id' => $question->id],
                            ['choice_text' => $choiceData['text'], 'is_correct' => $isCorrect]
                        );
                        $incomingChoiceIds[] = $choice->id;
                    }
                    Choice::where('question_id', $question->id)->whereNotIn('id', $incomingChoiceIds)->delete();
                }
            }
            Question::where('exam_id', $exam->id)->whereNotIn('id', $incomingQuestionIds)->delete();

            DB::commit();

            // ** THE FIX IS HERE **
            // Check if the request was an AJAX request. If so, return a JSON success message.
            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'تم تحديث الاختبار بنجاح!']);
            }

            // Otherwise, perform the standard redirect for non-JavaScript users.
            return redirect()->route('exams.index')->with('success', 'تم تحديث الاختبار بنجاح!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Exam update validation failed: ' . $e->getMessage(), ['errors' => $e->errors()]);

            // If it's an AJAX request, return validation errors as JSON
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'فشل التحقق من البيانات.', 'errors' => $e->errors()], 422);
            }

            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Exam update failed: ' . $e->getMessage());
            
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'فشل في تحديث الاختبار. الرجاء المحاولة مرة أخرى.'], 500);
            }

            return redirect()->back()->with('error', 'فشل في تحديث الاختبار. الرجاء المحاولة مرة أخرى: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified exam from storage.
     */
    public function destroy($id)
    {
        try {
            $exam = Exam::findOrFail($id);
            $exam->delete();

            return response()->json(['success' => true, 'message' => 'تم حذف الاختبار بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Exam deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في حذف الاختبار. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }
    public function createEmptyExam(Request $request)
    {
        $validated = $request->validate([
            'module_id'     => 'required|exists:modules,id',
            'new_exam_name' => 'required|string|max:255'
        ]);

        try {
            $exam = Exam::create([
                'module_id' => $validated['module_id'],
                'title'     => $validated['new_exam_name']
            ]);

            return response()->json([
                'success' => true,
                'exam_id' => $exam->id,
                'exam_title' => $exam->title
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create empty exam: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to create exam shell.'], 500);
        }
    }

    public function storeAutomaticChunk(Request $request)
    {
        $validated = $request->validate([
            'exam_id'        => 'required|exists:exams,id',
            'questions_text' => 'required|string',
        ]);

        $exam = Exam::find($validated['exam_id']);
        if (!$exam) {
            return response()->json(['success' => false, 'message' => 'Exam not found.'], 404);
        }

        // --- ROBUST PARSING LOGIC (from our previous step) ---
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

            // Create question and choices
            $question = Question::create(['exam_id' => $exam->id, 'question' => $questionText]);
            foreach ($options as $opt) {
                Choice::create([
                    'question_id' => $question->id,
                    'choice_text' => $opt['text'],
                    'is_correct'  => $opt['is_correct'],
                ]);
            }
            $totalImported++;
        }
        // --- END OF ROBUST PARSING LOGIC ---

        return response()->json([
            'success'       => true,
            'imported'      => $totalImported,
            'failed_count'  => count($failedBlocks),
            'failed_blocks' => $failedBlocks, // For debugging
            'import_errors' => $importErrors
        ]);
    }

    /**
     * AJAX: Get exams by module ID.
     */
    public function getExamsByModule($moduleId)
    {
        return response()->json(
            Exam::where('module_id', $moduleId)->select('id', 'title')->get()
        );
    }

    /**
     * AJAX: Get questions and choices by exam ID for preview/editing.
     */
    public function getQuestionsByExam($examId)
    {
        $exam = Exam::with('questions.choices')->findOrFail($examId);
        return response()->json($exam);
    }
}
