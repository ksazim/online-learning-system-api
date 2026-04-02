<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentTest;
use Laravel\Sanctum\PersonalAccessToken;
use App\Http\Resources\CourseResource;
use App\Http\Resources\CourseListResource;

class CourseController extends Controller
{
    public function list()
    {
        $list = Course::with('student')->get();

        return response()->json([
            'list' => CourseListResource::collection($list),
            'status' => 200
        ]);
    }

    public function courses()
    {
        $list = CourseEnrollment::with(['course'])->where('user_id', auth()->id())->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function single(string $slug)
    {
        $userId = $this->checkAuth();

        $course = Course::with([
            'instructor',
            'student',
            'curriculum.classes.studentContents' => function ($q) use ($userId) {
                if ($userId) {
                    $q->where('user_id', $userId);
                } else {
                    $q->whereRaw('1 = 0');
                }
            }
        ])
        ->where('slug', $slug)
        ->firstOrFail();

        return response()->json([
            'single' => new CourseResource($course),
            'status' => 200
        ]);
    }

    private function checkAuth()
    {
        $bearer = request()->bearerToken();
        if ($bearer) {
            // Check if token contains '|' separator
            if (strpos($bearer, '|') === false) {
                \Log::warning('Invalid token format: ' . substr($bearer, 0, 20) . '...');
                return null;
            }
            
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

    public function courseMetaInfo($slug)
    {
        try {
            // Fetch course data (same as your API)
            $course = Course::with(['instructor', 'curriculum'])
                ->where('slug', $slug)
                ->firstOrFail();
            
            // Return HTML view with meta tags
            return view('course_share', [
                'course' => $course,
                'frontendUrl' => env('FRONTEND_URL', 'http://localhost:5173')
            ]);
            
        } catch (\Exception $e) {
            // If course not found, redirect to frontend
            return redirect(env('FRONTEND_URL', 'http://localhost:5173') . '/course/' . $slug);
        }
    }

    public function attempts($testId)
    {
        $single = StudentTest::where('course_test_id', $testId)->where('user_id', auth()->id())->get();

        if(!$single) {
            return response()->json([
                'message' => "Not found",
                'status' => 404
            ]);
        }
        
        return response()->json([
            'attempts' => $single,
            'status' => 200
        ]);
        try {
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }
}
