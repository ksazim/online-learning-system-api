<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CourseTestContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TestContentController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_id' => 'required|exists:course_tests,id',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.question_type' => 'required|in:multiple-choice,descriptive',
            'questions.*.options' => 'nullable|array',
            'questions.*.correct_answer_option' => 'nullable|string',
            'questions.*.correct_answer' => 'required|string',  // ✅ Make this required
            'questions.*.score' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            foreach ($request->questions as $item) {
                CourseTestContent::create([
                    'course_test_id' => $request->test_id,
                    'question' => $item['question'],
                    'question_type' => $item['question_type'],
                    'options' => json_encode($item['options'] ?? []),
                    'correct_answer_option' => $item['correct_answer_option'] ?? null,
                    'correct_answer' => $item['correct_answer'],  // ✅ Use it directly from frontend
                    'score' => $item['score'] ?? null,
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 201,
                'message' => 'Questions saved successfully'
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $testId)
    {
        $validator = Validator::make($request->all(), [
            'questions' => 'required|array|min:1',
            'questions.*.id' => 'nullable|exists:course_test_contents,id',
            'questions.*.question' => 'required|string',
            'questions.*.question_type' => 'required|in:multiple-choice,descriptive',
            'questions.*.options' => 'nullable|array',
            'questions.*.correct_answer_option' => 'nullable|string',
            'questions.*.correct_answer' => 'nullable|string',
            'questions.*.score' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Get all existing question IDs for this test
            $existingQuestionIds = CourseTestContent::where('course_test_id', $testId)
                ->pluck('id')
                ->toArray();

            // Track which questions are being kept/updated
            $processedIds = [];

            foreach ($request->questions as $item) {
                $correctAnswer = null;
                
                // Handle multiple-choice correct answer
                if ($item['question_type'] === 'multiple-choice' && isset($item['options'], $item['correct_answer_option'])) {
                    // Get the correct answer from options using the key
                    $correctAnswer = $item['options'][$item['correct_answer_option']] ?? null;
                } elseif ($item['question_type'] === 'descriptive' && isset($item['correct_answer'])) {
                    $correctAnswer = $item['correct_answer'];
                }

                $questionData = [
                    'course_test_id' => $testId,
                    'question' => $item['question'],
                    'question_type' => $item['question_type'],
                    'options' => isset($item['options']) ? json_encode($item['options']) : null,
                    'correct_answer_option' => $item['correct_answer_option'] ?? null,
                    'correct_answer' => $correctAnswer,
                    'score' => $item['score'],
                ];

                // If question has an ID, update it; otherwise create new
                if (isset($item['id']) && $item['id']) {
                    CourseTestContent::where('id', $item['id'])
                        ->where('course_test_id', $testId) // Ensure it belongs to this test
                        ->update($questionData);
                    $processedIds[] = $item['id'];
                } else {
                    $newQuestion = CourseTestContent::create($questionData);
                    $processedIds[] = $newQuestion->id;
                }
            }

            // Delete questions that were not in the update request
            $questionsToDelete = array_diff($existingQuestionIds, $processedIds);
            if (!empty($questionsToDelete)) {
                CourseTestContent::whereIn('id', $questionsToDelete)->delete();
            }

            DB::commit();
            return response()->json([
                'status' => 200,
                'message' => 'Questions updated successfully',
                'processed' => count($processedIds),
                'deleted' => count($questionsToDelete)
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
