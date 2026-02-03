<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Exam;
use App\Models\UserAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function submitAnswers(Request $request, $examId)
    {
        $exam = Exam::with(['questions.choices'])->findOrFail($examId);
        $answers = $request->input('answers');
        $score = 0;
        $results = [];

        foreach ($exam->questions as $question) {
            $selectedChoice = $answers[$question->id] ?? null;
            $correctChoice = $question->choices->where('is_correct', 1)->first();

            $isCorrect = $correctChoice->id == $selectedChoice;
            if ($isCorrect) {
                $score++;
            }

            $results[$question->id] = [
                'selected_choice' => $selectedChoice,
                'correct_choice' => $correctChoice->id,
                'is_correct' => $isCorrect,
            ];
        }

        return response()->json([
            'score' => $score,
            'totalQuestions' => $exam->questions->count(),
            'results' => $results,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Answer $answer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Answer $answer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Answer $answer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Answer $answer)
    {
        //
    }
}
