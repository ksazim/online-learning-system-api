<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CourseTest;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\CourseClassContent;
use App\Models\StudentTest;
use App\Models\StudentContent;
use App\Models\StudentCourseProgress;

use Illuminate\Support\Facades\Validator;
use App\Models\StudentTestAnswer;
use App\Models\StudentClass;
use App\Models\StudentClassContent;
use App\Models\CourseEnrollment;

use Laravel\Sanctum\PersonalAccessToken;

class StudentTestController extends Controller
{
    public function getTest($courseSlug, $testSlug) 
    {
        $userId = $this->checkAuth();
        $courseId = Course::where('slug', $courseSlug)->pluck('id');
        $test = CourseTest::with('testContents')->where('course_id', $courseId)->where('slug', $testSlug)->first();
        $courseClassContent = CourseClassContent::where('id', $test?->course_class_content_id)->first();
        $courseClass = CourseClass::where('id', $courseClassContent->course_class_id)->first();

        if($courseClass->free == 'yes') {
            return response()->json([
                'test' => $test,
                'status' => 200
            ]);
        }

        if($userId) {
            return response()->json([
                'test' => $test,
                'status' => 200
            ]);
        } 

        return response()->json([
            'message' => 'You can not Participate in This Test',
            'status' => 401
        ]);
    }

    public function submit(Request $request)
    {
        // Validate incoming request
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'course_curriculum_id' => 'required|exists:course_curriculum,id',
            'course_class_id' => 'required|exists:course_classes,id',
            'course_class_content_id' => 'required|exists:course_class_contents,id',
            'course_test_id' => 'required|exists:course_tests,id',
            'score' => 'required|numeric',
            'total_score' => 'required|numeric',
            'percentage' => 'required|numeric',
            'passed' => 'required|boolean',
            'time_taken' => 'required|integer',
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:course_test_contents,id',
            'answers.*.selected_answer' => 'nullable|string',
            'answers.*.correct_answer' => 'required|string',
            'answers.*.is_correct' => 'required|boolean',
            'answers.*.score_earned' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        $userId = auth()->id();
        
        // Get course enrollment
        $enrollment = CourseEnrollment::where('user_id', $userId)
            ->where('course_id', $request->course_id)
            ->first();

        // if (!$enrollment) {
        //     return response()->json([
        //         'status' => 404,
        //         'message' => 'Course enrollment not found'
        //     ], 404);
        // }

        // Count correct and wrong answers
        $correctAnswers = collect($request->answers)->where('is_correct', true)->count();
        $wrongAnswers = collect($request->answers)->where('is_correct', false)->count();

        // Create student test record
        $studentTest = StudentTest::create([
            'course_test_id' => $request->course_test_id,
            'user_id' => $userId,
            'course_enrollment_id' => $enrollment->id ?? null,
            'test_score' => $request->percentage,
            'test_result' => $request->passed ? 'passed' : 'failed',
            'correct_answer' => $correctAnswers,
            'wrong_answer' => $wrongAnswers,
        ]);

        // Store individual answers
        foreach ($request->answers as $index => $answer) {
            StudentTestAnswer::create([
                'student_test_id' => $studentTest->id,
                'user_id' => $userId,
                'course_enrollment_id' => $enrollment->id ?? null,
                'q_no' => (string)($index + 1),
                'answer' => $answer['selected_answer'] ?? '',
                'assessment' => $answer['is_correct'] ? 'right' : 'wrong',
            ]);
        }

        // Update or create student_class_content record
        $studentClassContent = StudentClassContent::updateOrCreate(
            [
                'user_id' => $userId,
                'course_enrollment_id' => $enrollment->id ?? null,
                'course_id' => $request->course_id,
                'course_curriculum_id' => $request->course_curriculum_id,
                'course_class_id' => $request->course_class_id,
                'course_classes_content_id' => $request->course_class_content_id,
            ],
            [
                'updated_at' => now(),
            ]
        );

        // Update or create student_class record
        $studentClass = StudentClass::where([
            'user_id' => $userId,
            'course_enrollment_id' => $enrollment->id ?? null,
            'course_id' => $request->course_id,
            'course_curriculum_id' => $request->course_curriculum_id,
            'course_class_id' => $request->course_class_id,
        ])->first();

        if ($studentClass) {
            // If test passed, update status to completed
            if ($request->passed) {
                $studentClass->update([
                    'status' => 'completed',
                ]);
            } else {
                // If failed, keep as onprogress or set to failed
                $studentClass->update([
                    'status' => 'failed',
                ]);
            }
        } else {
            // Create new student_class record
            StudentClass::create([
                'course_id' => $request->course_id,
                'user_id' => $userId,
                'course_class_id' => $request->course_class_id,
                'course_curriculum_id' => $request->course_curriculum_id,
                'course_enrollment_id' => $enrollment->id ?? null,
                'status' => $request->passed ? 'completed' : 'failed',
            ]);
        }

        DB::commit();

        return response()->json([
            'status' => 200,
            'message' => 'Test submitted successfully',
            'data' => [
                'student_test_id' => $studentTest->id,
                'test_result' => $studentTest->test_result,
                'test_score' => $studentTest->test_score,
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $wrongAnswers,
                'passed' => $request->passed,
            ]
        ], 200);
        try {

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'status' => 500,
                'message' => 'Failed to submit test',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Get student test history
     */
    public function getTestHistory(Request $request, $courseTestId)
    {
        try {
            $userId = auth()->id();

            $tests = StudentTest::with(['courseTest', 'answers'])
                ->where('user_id', $userId)
                ->where('course_test_id', $courseTestId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'status' => 200,
                'data' => $tests
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to fetch test history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if student can retake test
     */
    public function canRetakeTest(Request $request, $courseTestId)
    {
        try {
            $userId = auth()->id();

            $lastAttempt = StudentTest::where('user_id', $userId)
                ->where('course_test_id', $courseTestId)
                ->orderBy('created_at', 'desc')
                ->first();

            $canRetake = !$lastAttempt || $lastAttempt->test_result === 'failed';

            return response()->json([
                'status' => 200,
                'can_retake' => $canRetake,
                'last_attempt' => $lastAttempt
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to check retake status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function checkAuth()
    {
        $bearer = request()->bearerToken();

        if ($bearer) {
            // Split token: {id}|{plainText}
            [$tokenId, $plainTextToken] = explode('|', $bearer, 2);

            $accessToken = PersonalAccessToken::find($tokenId);

            if ($accessToken && hash_equals(
                $accessToken->token,
                hash('sha256', $plainTextToken)
            )) {
                return $accessToken->tokenable_id;
            }
        }

        return null;
    }
}
